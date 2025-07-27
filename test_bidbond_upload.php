<?php
/**
 * Test script for bidbond upload functionality
 *
 * This script tests the bidbond upload functionality by making a POST request to the bidbonds endpoint
 * with a sample bidbond document.
 */

// Replace with your actual API token
$api_token = 'your_api_token_here';

// API endpoint
$url = 'http://localhost:8000/api/v1/dashboard/bidbonds';

// Sample data for creating a bidbond
$data = [
    'company_id' => 1, // Replace with an actual company ID
    'counterparty_id' => 1, // Replace with an actual counterparty ID
    'tender_number' => 'TEST-' . time(),
    'tender_purpose' => 'Test Bidbond Upload',
    'addressee' => 'Test Addressee',
    'amount' => 10000,
    'period' => 30,
    'start_date' => date('Y-m-d'),
    'template' => 1, // Replace with an actual template ID
];

// Sample PDF file for testing
// Create a sample PDF file if it doesn't exist
$sample_file = __DIR__ . '/sample_bidbond.pdf';
if (!file_exists($sample_file)) {
    $pdf_content = '%PDF-1.4
1 0 obj
<</Type /Catalog /Pages 2 0 R>>
endobj
2 0 obj
<</Type /Pages /Kids [3 0 R] /Count 1>>
endobj
3 0 obj
<</Type /Page /Parent 2 0 R /Resources 4 0 R /MediaBox [0 0 500 800] /Contents 6 0 R>>
endobj
4 0 obj
<</Font <</F1 5 0 R>>>>
endobj
5 0 obj
<</Type /Font /Subtype /Type1 /BaseFont /Helvetica>>
endobj
6 0 obj
<</Length 44>>
stream
BT /F1 24 Tf 100 700 Td (Sample Bidbond) Tj ET
endstream
endobj
xref
0 7
0000000000 65535 f
0000000009 00000 n
0000000056 00000 n
0000000111 00000 n
0000000212 00000 n
0000000250 00000 n
0000000317 00000 n
trailer
<</Size 7 /Root 1 0 R>>
startxref
410
%%EOF';
    file_put_contents($sample_file, $pdf_content);
    echo "Created sample PDF file: $sample_file\n";
}

// Initialize cURL
$curl = curl_init();

// Create a CURLFile object
$cfile = new CURLFile($sample_file, 'application/pdf', 'sample_bidbond.pdf');

// Add the file to the data array
$data['bidbond_document'] = $cfile;

// Set cURL options
curl_setopt_array($curl, [
    CURLOPT_URL => $url,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS => $data,
    CURLOPT_HTTPHEADER => [
        'Accept: application/json',
        'Authorization: Bearer ' . $api_token,
    ],
]);

// Execute the request
$response = curl_exec($curl);
$err = curl_error($curl);

// Close cURL
curl_close($curl);

// Output the result
if ($err) {
    echo "cURL Error: " . $err . "\n";
} else {
    echo "Response:\n";
    $response_data = json_decode($response, true);
    print_r($response_data);
}

echo "\n\nNote: You need to replace the placeholder values (api_token, company_id, counterparty_id, template) with actual values from your database.\n";
