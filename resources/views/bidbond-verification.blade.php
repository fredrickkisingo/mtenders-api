<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bidbond Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .verification-result {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            border-radius: 5px;
        }
        .verified {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .not-verified {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .details {
            margin-top: 20px;
        }
        .detail-row {
            display: flex;
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .detail-label {
            flex: 1;
            font-weight: bold;
        }
        .detail-value {
            flex: 2;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 0.8em;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Bidbond Verification</h1>
        </div>

        @if($verified)
            <div class="verification-result verified">
                <h2>✓ Verified</h2>
                <p>This bidbond is authentic and has been issued by our system.</p>
            </div>

            <div class="details">
                <h3>Bidbond Details</h3>

                <div class="detail-row">
                    <div class="detail-label">Reference Number:</div>
                    <div class="detail-value">{{ $bidbond->unique_id }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Issue Date:</div>
                    <div class="detail-value">{{ $issue_date }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Status:</div>
                    <div class="detail-value">{{ ucfirst($status) }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Payment Status:</div>
                    <div class="detail-value">{{ $paid }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Company:</div>
                    <div class="detail-value">{{ $company->name }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Counterparty:</div>
                    <div class="detail-value">{{ $counterparty->name }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tender Number:</div>
                    <div class="detail-value">{{ $tender->number }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tender Purpose:</div>
                    <div class="detail-value">{{ $tender->purpose }}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Tender Amount:</div>
                    <div class="detail-value">{{ number_format(round($tender->amount, 2)) }}</div>
                </div>
            </div>
        @else
            <div class="verification-result not-verified">
                <h2>✗ Not Verified</h2>
                <p>{{ $message }}</p>
            </div>
        @endif

        <div class="footer">
            <p>This verification was performed on {{ date('jS F Y') }} at {{ date('h:i A') }}.</p>
            <p>If you have any questions, please contact our support team. <a href="mailto:kannet@barakacredit.co.ke">kannet@barakacredit.co.ke</a></p>
        </div>
    </div>
</body>
</html>
