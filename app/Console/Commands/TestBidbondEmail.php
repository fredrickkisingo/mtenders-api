<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\BidbondRequested;
use App\Models\Bidbond;
use Barryvdh\DomPDF\Facade as PDF;
use App\Models\Signature;
use Illuminate\Support\Facades\File;

class TestBidbondEmail extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:bidbond-email';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test sending a bidbond email with PDF attachment';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Finding a bidbond to test with...');

        // Find a bidbond to test with
        $bidbond = Bidbond::latest()->first();

        if (!$bidbond) {
            $this->error('No bidbond found to test with.');
            return 1;
        }

        $this->info('Found bidbond: ' . $bidbond->unique_id);

        // Generate verification URL
        $verificationUrl = url("/verify-bidbond/{$bidbond->unique_id}");

        // Use QuickChart API to generate QR code
        $qrCodeUrl = "https://quickchart.io/qr?text=" . urlencode($verificationUrl) . "&size=150&margin=4";

        // Get signatures
        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        $this->info('Signature 1: ' . ($signature1 ? 'Found' : 'Not found'));
        $this->info('Signature 2: ' . ($signature2 ? 'Found' : 'Not found'));

        // Ensure the requests directory exists
        $requestsDir = public_path('requests');
        if (!File::exists($requestsDir)) {
            File::makeDirectory($requestsDir, 0755, true);
        }

        $pdfPath = public_path('requests/test_email_' . $bidbond->unique_id . '.pdf');

        $this->info('Generating PDF...');

        // Generate the PDF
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
            'tender_amount_words' => ucwords((new \NumberToWords\NumberToWords())->getNumberTransformer('en')->toWords($bidbond->tender->amount)),
            'tender_purpose' => $bidbond->tender->purpose,
            'company_name' => $bidbond->tender->company->name,
            'company_postal_address' => $bidbond->tender->company->postal_address,
            'company_physical_address' => $bidbond->tender->company->physical_address ?? '',
            'bank_name' => $bidbond->bank ? $bidbond->bank->name : '',
            'bank_physical_address' => $bidbond->bank ? $bidbond->bank->physical_address ?? '' : '',
            'bank_postal_address' => $bidbond->bank ? $bidbond->bank->postal_address ?? '' : '',
            'insurance_company_name' => $bidbond->insurance_company ? $bidbond->insurance_company->name : '',
            'insurance_company_physical_address' => $bidbond->insurance_company ? $bidbond->insurance_company->physical_address ?? '' : '',
            'insurance_company_postal_address' => $bidbond->insurance_company ? $bidbond->insurance_company->postal_address ?? '' : '',
            'bidbond_reference' => $bidbond->unique_id,
            'qr_code_url' => $qrCodeUrl,
            'signature1' => $signature1 ? asset($signature1->path) : '',
            'signature1_name' => $signature1 ? $signature1->title : '',
            'signature1_title' => $signature1 ? $signature1->title : '',
            'signature2' => $signature2 ? asset($signature2->path) : '',
            'signature2_name' => $signature2 ? $signature2->title : '',
            'signature2_title' => $signature2 ? $signature2->title : ''
        ]);

        // Save the PDF
        $pdf->save($pdfPath);

        $this->info('PDF generated at: ' . $pdfPath);

        // Send the email
        $this->info('Sending email...');
        Mail::to([
            'kannet@barakacredit.co.ke',
            'fredrickkisingo@gmail.com',
        ])->send(new BidbondRequested($bidbond, $pdfPath));

        $this->info('Email sent with bidbond PDF attachment.');

        return 0;
    }
}
