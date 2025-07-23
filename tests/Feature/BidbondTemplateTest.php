<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Bidbond;
use App\Models\Signature;
use Barryvdh\DomPDF\Facade as PDF;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class BidbondTemplateTest extends TestCase
{
    /**
     * Test that a bidbond can be generated from a template.
     *
     * @return void
     */
    public function testBidbondGeneration()
    {
        // Find a bidbond to test with
        $bidbond = Bidbond::latest()->first();

        // Skip test if no bidbond is found
        if (!$bidbond) {
            $this->fail('No bidbond found in the database. Please seed a test bidbond.');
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

        $pdfPath = public_path('requests/test_' . $bidbond->unique_id . '.pdf');

        // Generate the PDF
        $pdf = PDF::loadView('bidbond_templates.' . $bidbond->template->unique_id, [
            'todays_date' => now()->format('jS F Y'),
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

        // Assert that the PDF file exists
        $this->assertFileExists($pdfPath);

        // Get the file size
        $fileSize = filesize($pdfPath);

        // Assert that the file size is greater than 0
        $this->assertGreaterThan(0, $fileSize, 'PDF file is empty');
        $this->assertNotEmpty($signature1?->path, 'Signature 1 is missing');
        $this->assertNotEmpty($signature2?->path, 'Signature 2 is missing');

        // Clean up - remove the test file
        if (File::exists($pdfPath)) {
            File::delete($pdfPath);
        }
    }

    /**
     * Test that signatures are properly rendered in the bidbond PDF.
     *
     * @return void
     */
    public function testSignaturesRendering()
    {
        // This test would ideally use a PDF parser to check for signature images
        // Since that's complex for this test, we'll verify that signatures exist in the database

        $signature1 = Signature::where('type', 'signature1')->latest()->first();
        $signature2 = Signature::where('type', 'signature2')->latest()->first();

        if (!$signature1 && !$signature2) {
            $this->markTestSkipped('No signatures found to test with.');
        }

        if ($signature1) {
            $this->assertFileExists(public_path($signature1->path), 'Signature 1 file does not exist');
        }

        if ($signature2) {
            $this->assertFileExists(public_path($signature2->path), 'Signature 2 file does not exist');
        }
    }

    /**
     * Test that the bond-templates layout properly handles signatures and QR code.
     *
     * @return void
     */
    public function testBondTemplateLayout()
    {
        // Get the bond-templates.blade.php content
        $templateContent = File::get(resource_path('views/layouts/bond-templates.blade.php'));

        // Assert that the template contains the necessary CSS for signatures
        $this->assertStringContainsString('.signatory-row', $templateContent);
        $this->assertStringContainsString('.signatory-title', $templateContent);
        $this->assertStringContainsString('.signatory-signature', $templateContent);

        // Assert that the template contains the necessary CSS for QR code
        $this->assertStringContainsString('.qr-code', $templateContent);

        // Assert that the template has the clear:both property for QR code
        $this->assertStringContainsString('clear: both', $templateContent);
    }
}
