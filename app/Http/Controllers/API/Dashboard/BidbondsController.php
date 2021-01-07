<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Tender;
use App\Models\Counterparty;
use App\Models\BidbondPricing;
use App\Models\Setting;
use App\Models\Bidbond;
use App\Models\BondTemplate;
use App\Payment;
use Illuminate\Support\Str;
use Futurefast\Tradesk\SMS;
use File;
use PDF;
use Mail;
use App\Mail\BidbondRequested;
use NumberToWords\NumberToWords;

class BidbondsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Bidbond::class);

        return Bidbond::filter()->select('bidbonds.id as bidbond_id', 'bidbonds.unique_id as bidbond_secret', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'bidbonds.template_id as template_id', 'bidbonds.created_at as bidbond_created', 'bidbonds.charge as bidbond_charge', 'tenders.period as tender_period')
            ->join('tenders', 'tenders.id', '=', 'bidbonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', Bidbond::class);

        return [
            'companies' => Company::filter()->get(['id', 'name']),
            'counterparties' => Counterparty::get(['id', 'name'])
        ];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', Bidbond::class);

        $request->validate([
            'company_id' => 'required',
            'counterparty_id' => 'required|exists:counterparties,id',
            'tender_number' => 'required',
            'tender_purpose' => 'required',
            'addressee' => 'required',
            'amount' => 'required',
            'period' => 'required',
            'start_date' => 'required|date|date_format:Y-m-d',
            'template' => 'required|exists:bond_templates,id'
        ]);

        $data = $request->all();
        $bid_bond_charge = self::calculateBidBondCharge($data['amount'], auth()->guard('api')->user()->role_id);

        if (is_null($bid_bond_charge)) {
            return abort(422, 'The selected amount is out of scope. Try another amount.');
        }

        $excise_charge = ceil(0.2 * $bid_bond_charge);

        $indemnity_cost = Setting::where('option', 'indemnity_cost')->first()->value;

        $total_charge = $bid_bond_charge + $excise_charge + $indemnity_cost;

        $tender = Tender::create([
            'number' => $data['tender_number'], 
            'purpose' => $data['tender_purpose'], 
            'addressee' => $data['addressee'], 
            'effective_date' => $data['start_date'], 
            'amount' => $data['amount'], 
            'period' => $data['period'], 
            'company_id' => $data['company_id'], 
            'counterparty_id' => $data['counterparty_id']
        ]);;

        $bid_bond = Bidbond::create([
            'tender_id' => $tender->id,
            'charge' => $bid_bond_charge,
            'template_id' => $data['template'],
            'created_by' => auth()->guard('api')->id(),
            'excise_duty' => $excise_charge,
            'indemnity_cost' => $indemnity_cost,
            'total' => $total_charge,
            'unique_id' => $this->generateUniqueId()
        ]);

        return $bid_bond;
    }

    public function sendSms($bidbond)
    {
        $sms = SMS::config([
            'app_key' => '5fd8d260b4118',
            'app_secret' => 'D@t@2018#1234'
        ]);
    
        $sms->to(auth()->guard('api')->user()->phone_number)->message("Your bidbond request has been received. We will notify you once it is ready for download.")->send();
    }

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(Bidbond::where('unique_id', $id)->exists()) {
            return $this->generateUniqueId();
        }

        return 'B' . strtoupper($id);
    }

    public static function calculateBidBondCharge($amount, $group_id)
    {
        $role_id = $group_id == 0 ? 2 : $group_id;
        
        $pricing = BidbondPricing::where('user_group_id', '=', $role_id)
            ->where('lower_bound', '<=', $amount)
            ->where('upper_bound', '>=', $amount)
            ->first();

        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                return (float) $pricing->cost;
            }
            
            return (float) round($pricing->cost * $amount / 100); 
        }

        return null;
    }

    public function templates()
    {
        return BondTemplate::where('type', 'bidbond')->map(function($template) {
            return $template->parse();
        });
    }

    public function getPricing(Request $request)
    {
        $request->validate([
            'amount' => 'required'
        ]);

        $bid_bond_charge = self::calculateBidBondCharge($request->amount, auth()->guard('api')->user()->role_id);
        $excise_charge = ceil(0.2 * $bid_bond_charge);
        $indemnity_cost = Setting::where('option', 'indemnity_cost')->first()->value;

        $pricing = [
            'bid_bond_charge' => $bid_bond_charge,
            'excise_duty' => $excise_charge,
            'indemnity_cost' => $indemnity_cost,
            'total' => $bid_bond_charge + $excise_charge + $indemnity_cost
        ];

        return $pricing;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($unique_id)
    {
        $bidbond = Bidbond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('view', $bidbond);

        return [
            'number' => $bidbond->unique_id,
            'paid' => $bidbond->paid,
            'status' => $bidbond->status,
            'document' => asset($bidbond->document)
        ];
    }

    public function view($unique_id)
    {
        $bidbond = Bidbond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('view', $bidbond);

        if(! $bidbond->paid) {
            return 0;
        }

        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        return view('bidbond_templates.' . $bidbond->template->unique_id)->with([
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => number_format(round($bidbond->tender->amount, 2)),
            'tender_amount_words' => $numberTransformer->toWords($bidbond->tender->amount),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'bidbond_reference' => $bidbond->unique_id
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function uploadDocument(Request $request, $unique_id)
    {
        $request->validate([
            'bidbond' => 'required'
        ]);

        $bidbond = Bidbond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('upload', $bidbond);

        $document = $request->bidbond;
        $path = 'uploads/bidbonds/';
        $file_name = $bidbond->unique_id . '.' . $document->getClientOriginalExtension();

        File::put(public_path($path . $file_name), $document);

        $bidbond->update([
            'status' => 'confirmed',
            'document' => $path . $file_name
        ]);

        return 1;
    }

    public function getPaymentInfo(Request $request)
    {
        $request->validate([
            'secret' => 'required|exists:bidbonds,unique_id'
        ]);

        $bidbond = Bidbond::where('unique_id', $request->secret)->first();
        $this->authorize('view', $bidbond);

        $payment = Payment::where('account', $request->secret)->get()->sum('amount');

        return [
            'paid' => $bidbond->paid,
            'charge' => [
                'partial' => $payment > 0 ? 1 : 0,
                'total' => ceil($bidbond->total - $payment),
                'original' => ceil($bidbond->total),
                'paid' => $payment
            ]
        ];
    }

    public function confirmPayment(Request $request)
    {
        $bidbond = Bidbond::where('unique_id', $request->account)->first();
        $this->authorize('update', $bidbond);

        $payment = Payment::where('account', $request->account);

        if($payment->exists()) {
            if($payment->get()->sum('amount') >= $bidbond->total) {
                $bidbond->update([
                    'paid' => 1,
                    'status' => 'processing'
                ]);

                // $this->sendSms($bidbond);
                $this->sendEmail($bidbond);

                return 1;
            } else {
                return 2;
            }
        } else {
            return 0;
        }
    }

    public function sendEmail($bidbond)
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        $pdf = PDF::loadView('bidbond_templates.' . $bidbond->template->unique_id, [
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => round($bidbond->tender->amount, 2),
            'tender_amount_words' => $numberTransformer->toWords($bidbond->tender->amount),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'bidbond_reference' => $bidbond->unique_id
        ])->save(public_path('requests') . '/' . $bidbond->unique_id . '.pdf');

        Mail::to('skanake@barakacredit.co.ke')->send(new BidbondRequested($bidbond, public_path('requests') . '/' . $bidbond->unique_id . '.pdf'));
        Mail::to('fjebii@barakacredit.co.ke')->send(new BidbondRequested($bidbond, public_path('requests') . '/' . $bidbond->unique_id . '.pdf'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
