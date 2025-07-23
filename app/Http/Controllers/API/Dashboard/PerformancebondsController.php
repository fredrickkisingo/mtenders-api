<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Tender;
use App\Models\Counterparty;
use App\Models\Performancebond;
use App\Models\BondTemplate;
use App\Models\Signature;
use App\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\PerformancebondRequested;
use NumberToWords\NumberToWords;
use App\Jobs\SMSAlert;
use App\Traits\CalculatesPrice;
use App\Services\PaymentService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class PerformancebondsController extends Controller
{
    use CalculatesPrice;


    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Performancebond::class);

        return Performancebond::filter()->select('performancebonds.id as performancebond_id', 'performancebonds.unique_id as performancebond_secret', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'performancebonds.template_id as template_id', 'performancebonds.created_at as performancebond_created', 'performancebonds.charge as performancebond_charge', 'tenders.period as tender_period','performancebonds.status as status')
            ->join('tenders', 'tenders.id', '=', 'performancebonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->orderBy('performancebonds.created_at', 'desc')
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

        $performancebond_charge = $this->calculatePerformancebondCharge($data['amount'], auth()->guard('api')->user()->role_id, $request->period);

        if (is_null($performancebond_charge)) {

            return abort(422, 'The selected amount is out of scope. Try another amount.');
        }

        $total_charge = $this->getPerformancebondPricing($data['amount'], auth()->guard('api')->user()->role_id, $request->period);

        $tender = Tender::create([
            'number' => $data['tender_number'],
            'purpose' => $data['tender_purpose'],
            'addressee' => $data['addressee'],
            'effective_date' => $data['start_date'],
            'amount' => $data['amount'],
            'period' => $data['period'],
            'company_id' => $data['company_id'],
            'counterparty_id' => $data['counterparty_id']
        ]);

        $performancebond = Performancebond::create([
            'tender_id' => $tender->id,
            'charge' => $performancebond_charge,
            'template_id' => $data['template'],
            'created_by' => auth()->guard('api')->id(),
            'excise_duty' => 0,
            'indemnity_cost' => $total_charge['cash_cover'],
            'total' => $total_charge['total'],
            'unique_id' => $this->generateUniqueId()
        ]);

        return $performancebond;
    }

    public function sendSms()
    {
        dispatch(new SMSAlert(auth()->guard('api')->user()->phone_number, "Your performancebond request has been received. We will notify you once it is ready for download."));
    }

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(Performancebond::where('unique_id', $id)->exists()) {
            return $this->generateUniqueId();
        }

        return 'B' . strtoupper($id);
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
            'amount' => 'required',
            'period' => 'required'
        ]);

        return $this->getPerformancebondPricing($request->amount, auth()->guard('api')->user()->role_id, $request->period);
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
        $performancebond = Performancebond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('view', $performancebond);

        if(! $performancebond->paid) {
            return 0;
        }

        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        // Get bank and insurance company information
        $bank = null;
        if ($performancebond->bank_id) {
            $bank = \App\Bank::where('unique_id',$performancebond->bank_id)->first();
        }

        $insuranceCompany = null;
        if ($performancebond->insurance_company_id) {
            $insuranceCompany = \App\InsuranceCompany::where('unique_id',$performancebond->insurance_company_id)->first();
        }

        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        return view('bidbond_templates.' . $performancebond->template->unique_id)->with([
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $performancebond->tender->counterparty->name,
            'counter_party_postal_address' => $performancebond->tender->counterparty->postal_address,
            'counter_party_physical_address' => $performancebond->tender->counterparty->physical_address ?? '',
            'tender_addressee' => $performancebond->tender->addressee,
            'tender_effective_date' => $performancebond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $performancebond->tender->expiry(),
            'tender_period_days' => $performancebond->tender->period ?? '',
            'tender_number' => $performancebond->tender->number,
            'tender_amount_number' => number_format(round($performancebond->tender->amount, 2)),
            'tender_amount_words' => $numberTransformer->toWords($performancebond->tender->amount),
            'tender_purpose' => $performancebond->tender->purpose,
            'company_name' => $performancebond->tender->company->name,
            'company_postal_address' => $performancebond->tender->company->postal_address,
            'company_physical_address' => $performancebond->tender->company->physical_address ?? '',
            'bank_name' => $bank ? $bank->name : '',
            'bank_physical_address' => $bank ? $bank->physical_address ?? '' : '',
            'bank_postal_address' => $bank ? $bank->postal_address ?? '' : '',
            'insurance_company_name' => $insuranceCompany ? $insuranceCompany->name : '',
            'insurance_company_physical_address' => $insuranceCompany ? $insuranceCompany->physical_address ?? '' : '',
            'insurance_company_postal_address' => $insuranceCompany ? $insuranceCompany->postal_address ?? '' : '',
            'performancebond_reference' => $performancebond->unique_id,
            'signature1' => $signature1 ? url("/api/v1/dashboard/signatures/{$signature1->id}/file") : '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? url("/api/v1/dashboard/signatures/{$signature2->id}/file") : '',
            'signature2_name' => $signature2 ? $signature2->title : '',
            'signature2_title' => $signature2 ? $signature2->title : ''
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
            'performancebond' => 'required|file'
        ]);

        $performancebond = Performancebond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('upload', $performancebond);

        $document = $request->file('performancebond');
        $path = public_path('uploads/performancebonds/');
        $file_name = $performancebond->unique_id . '.' . $document->getClientOriginalExtension();
        $relativeUrl = 'uploads/performancebonds/' . $file_name;
        $absolutePath = public_path($relativeUrl);


        // Ensure the directory exists
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        File::put($absolutePath, file_get_contents($document->getRealPath()));

        // Store the file

        $performancebond->update([
            'status' => 'confirmed',
           'document' => $relativeUrl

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

        $payment = Payment::where('account', $request->secret)->where('status','paid')->get()->sum('amount');
        $payment_info= Payment::where('account', $request->secret)->get();
        return [
            'paid' => $performancebond->paid,
            'charge' => [
                'partial' => $payment > 0 ? 1 : 0,
                'total' => ceil($performancebond->total - $payment),
                'original' => ceil($performancebond->total),
                'paid' => $payment,
                'payment_info'=>$payment_info
            ]
        ];
    }

    public function confirmPayment(Request $request)
    {

        $performancebond = Performancebond::where('unique_id', $request->account)->first();
        $this->authorize('update', $performancebond);
        $merchant_request_id = $request->merchant_request_id;


        $payment = Payment::where('account', $request->account)->where('transaction_id', $merchant_request_id);

        if($payment->exists()) {
            $payment_info= $payment->first();


            if($payment->get()->sum('amount') >= $performancebond->total  && $payment_info->status == 'paid') {
                $performancebond->update([
                    'paid' => 1,
                    'status' => 'processing'
                ]);

                $this->sendSms($performancebond);
                $this->sendEmail($performancebond);

                return 1;
            }elseif($payment_info->status == 'cancelled'){
                return 3;
            }elseif( $payment_info->status == 'timed_out'){
                return 4;
            } else {
                return 2;
            }
        } else {
            return 0;

        }
    }

    public function sendEmail($performancebond)
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

           $bank = null;
        if ($performancebond->bank_id) {
            $bank = \App\Bank::where('unique_id',$performancebond->bank_id)->first();
        }

        $insuranceCompany = null;
        if ($performancebond->insurance_company_id) {
            $insuranceCompany = \App\InsuranceCompany::where('unique_id',$performancebond->insurance_company_id)->first();
        }


        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        $pdf = PDF::loadView('bidbond_templates.' . $performancebond->template->unique_id, [
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $performancebond->tender->counterparty->name,
            'counter_party_postal_address' => $performancebond->tender->counterparty->postal_address,
            'counter_party_physical_address' => $performancebond->tender->counterparty->physical_address ?? '',
            'tender_addressee' => $performancebond->tender->addressee,
            'tender_effective_date' => $performancebond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $performancebond->tender->expiry(),
            'tender_period_days' => $performancebond->tender->period_days ?? '',
            'tender_number' => $performancebond->tender->number,
            'tender_amount_number' => round($performancebond->tender->amount, 2),
            'tender_amount_words' => $numberTransformer->toWords($performancebond->tender->amount),
            'tender_purpose' => $performancebond->tender->purpose,
            'company_name' => $performancebond->tender->company->name,
            'company_postal_address' => $performancebond->tender->company->postal_address,
            'company_physical_address' => $performancebond->tender->company->physical_address ?? '',
            'bank_name' => $bank ? $bank->name : '',
            'bank_physical_address' => $bank ? $bank->physical_address ?? '' : '',
            'bank_postal_address' => $bank ? $bank->postal_address ?? '' : '',
            'insurance_company_name' => $insuranceCompany ? $insuranceCompany->name : '',
            'insurance_company_physical_address' => $insuranceCompany ? $insuranceCompany->physical_address ?? '' : '',
            'insurance_company_postal_address' => $insuranceCompany ? $insuranceCompany->postal_address ?? '' : '',
            'performancebond_reference' => $performancebond->unique_id,
            'signature1' => $signature1 ? url("/api/v1/dashboard/signatures/{$signature1->id}/file") : '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? url("/api/v1/dashboard/signatures/{$signature2->id}/file") : '',
            'signature2_name' => $signature2 ? $signature2->title : '',
            'signature2_title' => $signature2 ? $signature2->title : ''
        ])->save(public_path('requests') . '/' . $performancebond->unique_id . '.pdf');

        Mail::to([
            'skanake@barakacredit.co.ke',
            'fjebii@barakacredit.co.ke',
            'mtenders2020@gmail.com',
            'info@mtenders.co.ke'
        ])->queue(new PerformancebondRequested($performancebond, public_path('requests') . '/' . $performancebond->unique_id . '.pdf'));
    }

    public function initiatePayment(Request $request){


        $phone_number=  $request->phone_number;

        $unique_id = $request->unique_id;

        if (substr($phone_number, 0, 2) == "07" || substr($phone_number, 0, 1) == "01") {

            $phone_number = "254" . substr($phone_number, 1);

        }elseif(substr($phone_number,0,2) == "+2"){

            $phone_number = str_replace(["+", " "], "", $phone_number);

        } else {

            $phone_number = $phone_number;
        }


       $response =  $this->paymentService->initiateStk($request->amount, $phone_number,$phone_number);

       $response = json_decode($response);
       $response = $response->result->response;

       $response= json_decode($response,true);
       if (isset($response['MerchantRequestID'])) {
        // make pending transaction
        switch ($response['ResponseCode']) {
            case 0:

                // transaction is pending
                //carbon pass the time now
                $date_time = Carbon::now();
                $amount = $request->amount;

                //create a payment record here and set status to pending
                $payment = Payment::create([
                    'transaction_id' => $response['MerchantRequestID'],
                    'date_time' => $date_time,
                    'amount' => $amount,
                    'account' => $unique_id,
                    'phone' => $phone_number,
                    'status' => 'pending'
                ]);


                //record transaction for PCF whitelabel in order to tally for the 1 individual account


            default:
                break;
        }
    } else {
        // if (config('app.debug')) {
        //     throw new ErrorException($e->getMessage(), 1);
        // }

    }



       return  $response;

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
