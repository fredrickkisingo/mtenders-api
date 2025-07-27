<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Tender;
use App\Models\Counterparty;
use App\Models\Bidbond;
use App\Models\BondTemplate;
use App\Models\Signature;
use App\Payment;
use App\Bank;
use App\InsuranceCompany;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\BidbondRequested;
use NumberToWords\NumberToWords;
use App\Services\PaymentService;
use Carbon\Carbon;
use App\Jobs\SMSAlert;
use App\Traits\CalculatesPrice;
use GuzzleHttp\Client;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BidbondsController extends Controller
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
        $this->authorize('viewAny', Bidbond::class);

        return Bidbond::filter()->select('bidbonds.id as bidbond_id', 'bidbonds.unique_id as bidbond_secret',
            'tenders.addressee as tender_addressee',
            'tenders.effective_date as tender_effective_date',
            'tenders.period as tender_period',
            'tenders.number as tender_number', 'tenders.amount as tender_amount',
            'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name',
            'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address',
            'tenders.company_id as company_id', 'bidbonds.template_id as template_id',
            'bidbonds.created_at as bidbond_created', 'bidbonds.charge as bidbond_charge',
            DB::raw("DATE_ADD(tenders.effective_date, INTERVAL CAST(tenders.period AS UNSIGNED) DAY) as tender_expiry_date"),
            'tenders.period as tender_period','bidbonds.status as status')
            ->join('tenders', 'tenders.id', '=', 'bidbonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->orderBy('bidbonds.created_at', 'desc')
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
            'banks'=> Bank::get(['unique_id', 'name']),
            'insurance_companies'=> InsuranceCompany::get(['unique_id', 'name']),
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
            'template' => 'required|exists:bond_templates,id',
            'bidbond_document' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
        ]);

        $data = $request->all();
        $bid_bond_charge = $this->calculateBidBondCharge($data['amount'], auth()->guard('api')->user()->role_id,auth()->guard('api')->user());

        if (is_null($bid_bond_charge['charge'])) {
            return abort(422, 'The selected amount is out of scope. Try another amount.');
        }

        $total_charge = $bid_bond_charge['charge'];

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

        $unique_id = $this->generateUniqueId();

        // Handle document upload if provided
        $document_path = null;
        if ($request->hasFile('bidbond_document')) {
            $document = $request->file('bidbond_document');
            $path = 'uploads/bidbonds/';
            $file_name = $unique_id . '.' . $document->getClientOriginalExtension();

            // Ensure directory exists
            if (!File::exists(public_path($path))) {
                File::makeDirectory(public_path($path), 0777, true);
            }

            File::put(public_path($path . $file_name), file_get_contents($document->getRealPath()));
            $document_path = $path . $file_name;
        }

        $bid_bond = Bidbond::create([
            'tender_id' => $tender->id,
            'charge' => $bid_bond_charge['charge'],
            'template_id' => $data['template'],
            'created_by' => auth()->guard('api')->id(),
            'excise_duty' => 0,
            'bank_id' => isset($data['bank_id']) ? $data['bank_id'] : null,
            'insurance_company_id' => isset($data['insurance_id']) ? $data['insurance_id'] : null,
            'indemnity_cost' => 0,
            'total' => $total_charge,
            'unique_id' => $unique_id,
            'document' => $document_path,
            'status' => $document_path ? 'confirmed' : 'pending'
        ]);

        //here send the email containing the template content
        return $bid_bond;
    }

    public function sendSms($bidbond)
    {
        dispatch(new SMSAlert(auth()->guard('api')->user()->phone_number, "Your bidbond request has been received. We will notify you once it is ready for download."));
    }

    public function generateUniqueId()
    {
        $id = Str::random(5);

        if(Bidbond::where('unique_id', $id)->exists()) {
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
            'amount' => 'required'
        ]);

        return $this->getBidbondPricing($request->amount, auth()->guard('api')->user()->role_id,auth()->guard('api')->user());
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

        $bank = null;
        if ($bidbond->bank_id) {
            $bank = \App\Bank::where('unique_id',$bidbond->bank_id)->first();
        }

        $insuranceCompany = null;
        if ($bidbond->insurance_company_id) {
            $insuranceCompany = \App\InsuranceCompany::where('unique_id',$bidbond->insurance_company_id)->first();
        }

        // Generate verification URL
        $verificationUrl = url("/verify-bidbond/{$bidbond->unique_id}");

        // Generate QR code URL using QuickChart API
        $qrCodeData = [
            'reference' => $bidbond->unique_id,
            'company' => $bidbond->tender->company->name,
            'date' => now()->format('Y-m-d'),
            'amount' => round($bidbond->tender->amount, 2),
            'verify_url' => $verificationUrl
        ];

        // Use QuickChart API to generate QR code
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($verificationUrl) . "&size=150&margin=4";

        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();


        return view('bidbond_templates.' . $bidbond->template->unique_id)->with([
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'counter_party_physical_address' => $bidbond->tender->counterparty->physical_address ?? '',
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_period_days' => $bidbond->tender->period ?? '',
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => number_format(round($bidbond->tender->amount, 2)),
            'tender_amount_words' => ucwords($numberTransformer->toWords($bidbond->tender->amount)),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'company_physical_address' => $bidbond->tender->company->physical_address ?? '',
            'bank_name' => $bank ? $bank->name : '',
            'bank_physical_address' => $bank ? $bank->physical_address ?? '' : '',
            'bank_postal_address' => $bank ? $bank->postal_address ?? '' : '',
            'insurance_company_name' => $insuranceCompany ? $insuranceCompany->name : '',
            'insurance_company_physical_address' => $insuranceCompany ? $insuranceCompany->physical_address ?? '' : '',
            'insurance_company_postal_address' => $insuranceCompany ? $insuranceCompany->postal_address ?? '' : '',
            'bidbond_reference' => $bidbond->unique_id,
            'qr_code_url' => $qrCodeUrl,
            'signature1' => $signature1 ? $signature1->file_url : '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? $signature2->file_url : '',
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
            'bidbond' => 'required'
        ]);

        $bidbond = Bidbond::where('unique_id', $unique_id)->firstOrFail();
        $this->authorize('upload', $bidbond);

        $document = $request->bidbond;
        $path = 'uploads/bidbonds/';
        $file_name = $bidbond->unique_id . '.' . $document->getClientOriginalExtension();

        File::put(public_path($path . $file_name), file_get_contents($document->getRealPath()));

        $bidbond->update([
            'status' => 'confirmed',
            'document' => $path . $file_name
        ]);
        //here we can now maybe send a notification to a client/customer/bank/insurance
        return 1;
    }



    public function getPaymentInfo(Request $request)
    {
        $request->validate([
            'secret' => 'required|exists:bidbonds,unique_id'
        ]);

        $bidbond = Bidbond::where('unique_id', $request->secret)->first();
        $this->authorize('view', $bidbond);

        $payment = Payment::where('account', $request->secret)->where('status','=','paid')->get()->sum('amount');
        $payment_info= Payment::where('account', $request->secret)->get();

        return [
            'paid' => $bidbond->paid,
            'charge' => [
                'partial' => $payment > 0 ? 1 : 0,
                'total' => ceil($bidbond->total - $payment),
                'original' => ceil($bidbond->total),
                'paid' => $payment,
                'payment_info'=>$payment_info

            ]
        ];
    }

    public function confirmPayment(Request $request): int
    {

        $bidbond = Bidbond::where('unique_id', $request->account)->first();
        $merchant_request_id = $request->merchant_request_id;

        $payment = Payment::where('account', $request->account)->where('transaction_id', $merchant_request_id);

        //payment is being received by mpesa.
        if($payment->exists()) {

            $payment_info= $payment->first();

            if($payment->get()->sum('amount') >= $bidbond->charge && $payment_info->status === 'paid') {
                $bidbond->update([
                    'paid' => 1,
                    'status' => 'processing'
                ]);

//                $this->sendSms($bidbond);
                $this->sendEmail($bidbond);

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

    public function sendEmail($bidbond)
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        // Get bank and insurance company information
        $bank = null;

        if ($bidbond->bank_id) {
            $bank = \App\Bank::where('unique_id',$bidbond->bank_id)->first();
        }

        $insuranceCompany = null;
        if ($bidbond->insurance_company_id) {
            $insuranceCompany = \App\InsuranceCompany::where('unique_id',$bidbond->insurance_company_id)->first();
        }


        // Generate verification URL
        $verificationUrl = url("/verify-bidbond/{$bidbond->unique_id}");

        // Generate QR code URL using QuickChart API
        $qrCodeData = [
            'reference' => $bidbond->unique_id,
            'company' => $bidbond->tender->company->name,
            'date' => now()->format('Y-m-d'),
            'amount' => round($bidbond->tender->amount, 2),
            'verify_url' => $verificationUrl
        ];

        // Use QuickChart API to generate QR code
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($verificationUrl) . "&size=150&margin=4";

        // Get s
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        // Ensure the requests directory exists
        $requestsDir = public_path('requests');
        if (!File::exists($requestsDir)) {
            File::makeDirectory($requestsDir, 0755, true);
        }

        $pdfPath = public_path('requests/' . $bidbond->unique_id . '.pdf');

        $pdf = PDF::loadView('bidbond_templates.' . $bidbond->template->unique_id, [
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'counter_party_physical_address' => $bidbond->tender->counterparty->physical_address ?? '',
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_period_days' => $bidbond->tender->period ?? '',
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => round($bidbond->tender->amount, 2),
            'tender_amount_words' => ucwords($numberTransformer->toWords($bidbond->tender->amount)),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'company_physical_address' => $bidbond->tender->company->physical_address ?? '',
            'bank_name' => $bank ? $bank->name : '',
            'bank_physical_address' => $bank ? $bank->physical_address ?? '' : '',
            'bank_postal_address' => $bank ? $bank->postal_address ?? '' : '',
            'insurance_company_name' => $insuranceCompany ? $insuranceCompany->name : '',
            'insurance_company_physical_address' => $insuranceCompany ? $insuranceCompany->physical_address ?? '' : '',
            'insurance_company_postal_address' => $insuranceCompany ? $insuranceCompany->postal_address ?? '' : '',
            'bidbond_reference' => $bidbond->unique_id,
            'qr_code_url' => $qrCodeUrl,
            'signature1' => $signature1 ? $signature1->file_url: '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? $signature2->file_url : '',
            'signature2_name' => $signature2 ? $signature2->title : '',
            'signature2_title' => $signature2 ? $signature2->title : ''
        ])->save($pdfPath);

        // Store the document path in the database
        $relativePath = 'requests/' . $bidbond->unique_id . '.pdf';
        $bidbond->update([
            'document' => $relativePath
        ]);


//Get the customer who created the bidbond
        $customer = User::find($bidbond->created_by);

        Mail::to([
            'kannet@barakacredit.co.ke',
            'fredrickkisingo@gmail.com',
            $customer ? $customer->email : null,
        ])->send(new BidbondRequested($pdf, $pdfPath, $bidbond));

//        send this mail now to the bank or insurance company
        //        Mail::to([
        //            $bank_email
        //        ])->queue(new BidbondRequested($bidbond, public_path('requests') . '/' . $bidbond->unique_id . '.pdf'));

        // Get email address from bank or insurance company
        $email_address = null;
//        if ($bidbond->bank_id) {
//            $email_address = Bank::where('unique_id', $bidbond->bank_id)->value('email_address');
//        } elseif ($bidbond->insurance_company_id) {
//            $email_address = InsuranceCompany::where('unique_id', $bidbond->insurance_company_id)->value('email_address');
//        }
//
    }


    /**
     * Generate PDF for a bidbond
     *
     * @param Bidbond $bidbond The bidbond object
     * @return string The path to the generated PDF
     */
    public function downloadPdf($bidbond)
    {
        $numberToWords = new NumberToWords();
        $numberTransformer = $numberToWords->getNumberTransformer('en');

        // Get bank and insurance company information
        $bank = null;
        if ($bidbond->bank_id) {
            $bank = \App\Bank::where('unique_id', $bidbond->bank_id)->first();
        }

        $insuranceCompany = null;
        if ($bidbond->insurance_company_id) {
            $insuranceCompany = \App\InsuranceCompany::where('unique_id', $bidbond->insurance_company_id)->first();
        }

        // Generate verification URL
        $verificationUrl = url("/verify-bidbond/{$bidbond->unique_id}");

        // Use QuickChart API to generate QR code
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($verificationUrl) . "&size=150&margin=4";

        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        // Ensure the requests directory exists
        $requestsDir = public_path('requests');
        if (!File::exists($requestsDir)) {
            File::makeDirectory($requestsDir, 0755, true);
        }
        $pdfPath = public_path('requests/' . $bidbond->unique_id . '.pdf');

       PDF::loadView('bidbond_templates.' . $bidbond->template->unique_id, [
            'todays_date'=> now()->format('jS F Y'),
            'counter_party_name' => $bidbond->tender->counterparty->name,
            'counter_party_postal_address' => $bidbond->tender->counterparty->postal_address,
            'counter_party_physical_address' => $bidbond->tender->counterparty->physical_address ?? '',
            'tender_addressee' => $bidbond->tender->addressee,
            'tender_effective_date' => $bidbond->tender->effective_date->format('jS F Y'),
            'tender_expiry_date' => $bidbond->tender->expiry(),
            'tender_period_days' => $bidbond->tender->period ?? '',
            'tender_number' => $bidbond->tender->number,
            'tender_amount_number' => round($bidbond->tender->amount, 2),
            'tender_amount_words' => ucwords($numberTransformer->toWords($bidbond->tender->amount)),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'company_physical_address' => $bidbond->tender->company->physical_address ?? '',
            'bank_name' => $bank ? $bank->name : '',
            'bank_physical_address' => $bank ? $bank->physical_address ?? '' : '',
            'bank_postal_address' => $bank ? $bank->postal_address ?? '' : '',
            'insurance_company_name' => $insuranceCompany ? $insuranceCompany->name : '',
            'insurance_company_physical_address' => $insuranceCompany ? $insuranceCompany->physical_address ?? '' : '',
            'insurance_company_postal_address' => $insuranceCompany ? $insuranceCompany->postal_address ?? '' : '',
            'bidbond_reference' => $bidbond->unique_id,
            'qr_code_url' => $qrCodeUrl,
            'signature1' => $signature1 ? url("/api/v1/dashboard/signatures/{$signature1->id}/file") : '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? url("/api/v1/dashboard/signatures/{$signature2->id}/file") : '',
            'signature2_name' => $signature2 ? $signature2->title : '',
            'signature2_title' => $signature2 ? $signature2->title : ''
        ])->save($pdfPath);

        // Store the document path in the database
        $relativePath = 'requests/' . $bidbond->unique_id . '.pdf';
        $bidbond->update([
            'document' => $relativePath
        ]);

        return $pdfPath;
    }

    /**
     * Download the PDF for a bidbond
     *
     * @param string $id The unique ID of the bidbond
     * @return BinaryFileResponse
     */
    public function downloadBidbondPdf($id): BinaryFileResponse
    {
        // Find the bid-bond
        $bidbond = Bidbond::where('unique_id', $id)->first();

        if (!$bidbond) {
            return response()->json(['error' => 'Bidbond not found.'], 404);
        }

        // Check if the PDF exists, if not generate it
        $pdfPath = public_path('requests') . '\\' . $bidbond->unique_id . '.pdf';

        if (!File::exists($pdfPath)) {
            $pdfPath = $this->downloadPdf($bidbond);
        }

        // Return the PDF as a download
        return response()->download($pdfPath, $bidbond->unique_id . '.pdf', [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $bidbond->unique_id . '.pdf"'
        ]);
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
     * @return JsonResponse
     */
    public function destroy($id)
    {
        //if bid-bond does not exist return error message
        $bidbond = Bidbond::where('unique_id', $id)->first();
        if (!$bidbond) {
            return response()->json(['error' => 'Bid-bond not found.'], 404);
        }

        $this->authorize('delete', $bidbond);

        $bidbond->delete();
        return response()->json(['message' => 'Bidbond deleted successfully.']);

    }

    /**
     * Decline/reject a bidbond
     *
     * @param string $id The unique ID of the bidbond
     * @return JsonResponse
     */
    public function decline($id)
    {
        $bidbond = Bidbond::where('unique_id', $id)->first();

        if (!$bidbond) {
            return response()->json(['error' => 'Bid-bond not found.'], 404);
        }

        $this->authorize('update', $bidbond);

        // Update the status to declined
        $bidbond->update([
            'status' => 'declined'
        ]);

        return response()->json(['message' => 'Bidbond declined successfully.']);
    }


    public function initiatePayment(Request $request){


        $phone_number=  $request->phone_number;

        $unique_id = $request->unique_id;

        if (substr($phone_number, 0, 2) == "07" || substr($phone_number, 0, 1) == "01") {

            $phone_number = "254" . substr($phone_number, 1);

        } elseif(substr($phone_number,0,2) == "+2"){

            $phone_number = str_replace(["+", " "], "", $phone_number);

        }



        $response =  $this->paymentService->initiateStk($request->amount, $phone_number);

        \Log::info("stk push resp");
        \Log::info($response);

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
}
