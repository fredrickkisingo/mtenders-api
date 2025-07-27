# Bidbond Upload Documentation

## Overview

This document describes the functionality for uploading bidbond documents during the bidbond creation process. Previously, bidbonds could only be created without documents, and documents had to be uploaded in a separate step. Now, users can upload a bidbond document at the time of creation.

## API Endpoint

The bidbond creation endpoint now accepts file uploads:

```
POST /api/v1/dashboard/bidbonds
```

## Request Parameters

The endpoint accepts the following parameters:

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| company_id | integer | Yes | ID of the company |
| counterparty_id | integer | Yes | ID of the counterparty |
| tender_number | string | Yes | Tender number |
| tender_purpose | string | Yes | Purpose of the tender |
| addressee | string | Yes | Addressee of the bidbond |
| amount | numeric | Yes | Amount of the bidbond |
| period | integer | Yes | Period in days |
| start_date | date | Yes | Start date (format: Y-m-d) |
| template | integer | Yes | ID of the bond template |
| bank_id | string | No | ID of the bank (if applicable) |
| insurance_id | string | No | ID of the insurance company (if applicable) |
| bidbond_document | file | No | Bidbond document file (PDF, DOC, DOCX, JPG, JPEG, PNG, max 10MB) |

## Response

The endpoint returns the created bidbond object with the following fields:

```json
{
  "id": 123,
  "tender_id": 456,
  "charge": 1000,
  "template_id": 1,
  "created_by": 789,
  "excise_duty": 0,
  "bank_id": "BANK123",
  "insurance_company_id": null,
  "indemnity_cost": 0,
  "total": 1000,
  "unique_id": "BABCD1",
  "document": "uploads/bidbonds/BABCD1.pdf",
  "status": "confirmed",
  "created_at": "2025-07-27T16:00:00.000000Z",
  "updated_at": "2025-07-27T16:00:00.000000Z"
}
```

## Status Values

The bidbond status will be set based on whether a document was uploaded:

- If a document is uploaded: `confirmed`
- If no document is uploaded: `pending`

## Example Usage

### Using cURL

```bash
curl -X POST \
  http://example.com/api/v1/dashboard/bidbonds \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer YOUR_API_TOKEN' \
  -F 'company_id=1' \
  -F 'counterparty_id=1' \
  -F 'tender_number=TENDER-123' \
  -F 'tender_purpose=Construction Project' \
  -F 'addressee=Company XYZ' \
  -F 'amount=10000' \
  -F 'period=30' \
  -F 'start_date=2025-07-27' \
  -F 'template=1' \
  -F 'bidbond_document=@/path/to/document.pdf'
```

### Using PHP

See the `test_bidbond_upload.php` script for an example of how to upload a bidbond document using PHP and cURL.

## Notes

- The uploaded document will be stored in the `public/uploads/bidbonds/` directory with the bidbond's unique ID as the filename.
- If no document is uploaded during creation, you can still upload it later using the existing endpoint:
  ```
  POST /api/v1/dashboard/bidbonds/{unique_id}/document
  ```
- Maximum file size is 10MB.
- Supported file types: PDF, DOC, DOCX, JPG, JPEG, PNG.
