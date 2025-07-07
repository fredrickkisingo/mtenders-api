<html>
<head>
    <title>{{env('APP_NAME')}} High Amount Bidbond Requested</title>
    <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

    <style>
        #quotation {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 60%;
        }

        #quotation td, #quotation th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        #quotation tr:nth-child(even){background-color: #f2f2f2;}

        #quotation tr:hover {background-color: #ddd;}

        #quotation th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            color: #111;
            font-weight: bold;
            font-size: 14px;
        }

        #quotation td {
            color: #111;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-warning {
            color: #8a6d3b;
            background-color: #fcf8e3;
            border-color: #faebcc;
        }
    </style>
</head>
<body>

<h3 style="color: #111">Hello,</h3>

<p>This is a notification regarding a bidbond request that exceeds the maximum allowed amount.</p>

<div class="alert alert-warning">
    <p><strong>Attention Required:</strong> {{ $user->name }} {{ $user->last_name }} {{ $user->surname }}, of phone number {{ $user->phone_number }} and email address {{ $user->email }} has requested a bidbond with an amount of <strong>{{ number_format($amount, 2) }}</strong>.</p>
</div>

<p>Please review this request and take appropriate action.</p>

<p>Thank you,<br>
{{ env('APP_NAME') }} Team</p>

</body>
</html>
