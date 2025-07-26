# Bidbond Email and Download Functionality

This document describes the implementation of the functionality for customers to receive their bidbonds directly to their emails once they've paid and also be able to download them.

## Overview

When a customer pays for a bidbond, the system now automatically:
1. Sends an email to the customer with the bidbond document attached
2. Provides a link in the email for the customer to download the bidbond directly from the website

## Implementation Details

### 1. Email Functionality

The email functionality has been implemented in the following files:

#### BidbondsController.php

The `sendEmail` method in `BidbondsController.php` has been modified to:
- Get the customer's email address from the `created_by` field in the bidbond
- Include the customer's email address in the recipients list
- Pass the bidbond object to the email template for displaying detailed information

```php
//Get the customer who created the bidbond
$customer = \App\Models\User::find($bidbond->created_by);

//also send to user who requested and to the customer
Mail::to([
    'kannet@barakacredit.co.ke',
    'fredrickkisingo@gmail.com',
    $customer ? $customer->email : null,
])->send(new BidbondRequested($pdf, $pdfPath, $bidbond));
```

#### BidbondRequested.php

The `BidbondRequested` mail class has been updated to:
- Accept the bidbond object as a parameter
- Pass the bidbond object to the email template

```php
public function __construct($pdf, $document, $bidbond = null)
{
    $this->pdf = $pdf;
    $this->document = $document;
    $this->bidbond = $bidbond;
}
```

#### bidbond-requested.blade.php

The email template has been completely redesigned to:
- Display a clear header announcing that the bidbond is ready
- Include a personalized greeting using the company name
- Show detailed information about the bidbond (reference number, tender number, amount, status, date issued)
- Provide instructions on how to download the bidbond
- Include a download button with a link to the download endpoint
- Have a professional and user-friendly design

### 2. Download Functionality

The download functionality was already implemented in the `downloadBidbondPdf` method in `BidbondsController.php`. This method:
- Finds the bidbond by its unique ID
- Checks if the PDF exists, and if not, generates it
- Returns the PDF as a download response with appropriate headers

```php
public function downloadBidbondPdf($id)
{
    // Find the bidbond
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
```

## Testing

To test this functionality:
1. Create a new bidbond
2. Make a payment for the bidbond
3. Check that the email is sent to the customer with the bidbond attached
4. Verify that the download link in the email works correctly

## Notes

- The email is sent to both the system administrators and the customer
- The bidbond document is attached to the email
- The email includes a link to download the bidbond directly from the website
- The download functionality works even if the customer doesn't have the email, as long as they have the bidbond ID
