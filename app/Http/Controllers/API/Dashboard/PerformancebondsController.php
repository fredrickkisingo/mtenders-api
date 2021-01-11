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

class PerformancebondsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Performancebond::class);

        return Performancebond::filter()->select('performancebonds.id as bidbond_id', 'performancebonds.unique_id as bidbond_secret', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'performancebonds.template_id as template_id', 'performancebonds.created_at as bidbond_created', 'performancebonds.charge as bidbond_charge', 'tenders.period as tender_period')
            ->join('tenders', 'tenders.id', '=', 'performancebonds.tender_id')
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
        $this->authorize('create', Performancebond::class);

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
        $this->authorize('create', Performancebond::class);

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
        $bid_bond_charge = self::calculatePerformancebondCharge($data['amount'], auth()->guard('api')->user()->role_id);

        if (is_null($bid_bond_charge)) {
            return abort(422, 'The selected amount is out of scope. Try another amount.');
        }

        $excise_charge = 0.2 * $bid_bond_charge;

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

        $bid_bond = Performancebond::create([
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

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(Bidbond::where('unique_id', $id)->exists()) {
            return $this->generateUniqueId();
        }

        return 'P' . strtoupper($id);
    }

    public static function calculatePerformancebondCharge($amount, $group_id)
    {
        $role_id = $group_id == 0 ? 2 : $group_id;

        $pricing = PerformancebondPricing::where('user_group_id', '=', $role_id)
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
        return BondTemplate::where('type', 'performancebond')->map(function($template) {
            return $template->parse();
        });
    }

    public function getPricing(Request $request)
    {
        $request->validate([
            'amount' => 'required'
        ]);

        $bid_bond_charge = self::calculatePerformancebondCharge($request->amount, auth()->guard('api')->user()->role_id);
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
        $performancebond = Performancebond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('view', $performancebond);

        return [
            'number' => $performancebond->unique_id,
            'paid' => $performancebond->paid,
            'status' => $performancebond->status,
            'document' => asset($performancebond->document)
        ];
    }

    public function view($unique_id)
    {
        $performance = Performancebond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('view', $performance);

        if(! $performance->paid) {
            return 0;
        }

        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        return view('performancebond_templates.' . $performancebond->template->unique_id)->with([
            'todays_date'=> now()->format('jS, F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('Y-m-d'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => round($bidbond->tender->amount, 2),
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
            'performancebond' => 'required'
        ]);

        $performancebond = Performancebond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('upload', $performancebond);

        $document = $request->performancebond;
        $path = 'uploads/performancebonds/';
        $file_name = $performancebond->unique_id . '.' . $document->getClientOriginalExtension();

        File::put(public_path($path . $file_name), $document);

        $performancebond->update([
            'status' => 'confirmed',
            'document' => $path . $file_name
        ]);

        return 1;
    }

    public function getPaymentInfo(Request $request)
    {
        $request->validate([
            'secret' => 'required|exists:performancebonds,unique_id'
        ]);

        $performancebond = Performancebond::where('unique_id', $request->secret)->first();
        $this->authorize('view', $performancebond);

        $payment = Payment::where('account', $request->secret)->get()->sum('amount');

        return [
            'paid' => $performancebond->paid,
            'charge' => [
                'partial' => $payment > 0 ? 1 : 0,
                'total' => $performancebond->total - $payment,
                'original' => $performancebond->total,
                'paid' => $payment
            ]
        ];
    }

    public function confirmPayment(Request $request)
    {
        $performancebond = Performancebond::where('unique_id', $request->account)->first();
        $this->authorize('update', $performancebond);

        $payment = Payment::where('account', $request->account);

        if($payment->exists()) {
            if($payment->get()->sum('amount') >= $performancebond->total) {
                $performancebond->update([
                    'paid' => 1,
                    'status' => 'processing'
                ]);

                return 1;
            } else {
                return 2;
            }
        } else {
            return 0;
        }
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
