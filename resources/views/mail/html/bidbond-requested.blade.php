<html>
<head>
  <title>{{env('APP_NAME')}} Bidbond Requested</title>
  <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

  <style>
    body {
        font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
        color: #333;
        line-height: 1.6;
    }
    .container {
        max-width: 650px;
        margin: 0 auto;
        padding: 20px;
    }
    .header {
        text-align: center;
        margin-bottom: 30px;
    }
    .logo {
        max-width: 150px;
    }
    .content {
        background-color: #f9f9f9;
        padding: 25px;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .bidbond-details {
        margin: 20px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        background-color: #fff;
    }
    .bidbond-details table {
        width: 100%;
    }
    .bidbond-details th {
        text-align: left;
        padding: 8px;
        color: #555;
        font-weight: bold;
    }
    .bidbond-details td {
        padding: 8px;
    }
    .download-button {
        display: inline-block;
        background-color: #4CAF50;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 15px;
    }
    .download-button:hover {
        background-color: #45a049;
        color: white;
    }
    .footer {
        text-align: center;
        margin-top: 30px;
        font-size: 12px;
        color: #777;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Your Bidbond is Ready!</h2>
    </div>

    <div class="content">
      <h3>Hello{{ isset($bidbond) && isset($bidbond->tender) && isset($bidbond->tender->company) ? ' ' . $bidbond->tender->company->name : '' }},</h3>

      <p>Thank you for your payment. Your bidbond has been processed successfully and is now ready for use.</p>

      <p>You can find your bidbond document attached to this email. Additionally, you can download it directly from our website using the link below.</p>

      @if(isset($bidbond))
      <div class="bidbond-details">
        <h4>Bidbond Details:</h4>
        <table>
          <tr>
            <th>Reference Number:</th>
            <td>{{ $bidbond->unique_id }}</td>
          </tr>
          @if(isset($bidbond->tender))
          <tr>
            <th>Tender Number:</th>
            <td>{{ $bidbond->tender->number }}</td>
          </tr>
          <tr>
            <th>Amount:</th>
            <td>{{ number_format($bidbond->tender->amount, 2) }}</td>
          </tr>
          @endif
          <tr>
            <th>Status:</th>
            <td>{{ ucfirst($bidbond->status) }}</td>
          </tr>
          <tr>
            <th>Date Issued:</th>
            <td>{{ date('j F Y', strtotime($bidbond->updated_at)) }}</td>
          </tr>
        </table>
      </div>

      <p>To download your bidbond directly from our website, please click the button below:</p>

      <a href="{{ url('/api/v1/dashboard/bidbonds/' . $bidbond->unique_id . '/download-pdf') }}" class="download-button">Download Bidbond</a>

      <p style="margin-top: 20px;">If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
      @else
      <p>Find attached the requested bidbond.</p>
      @endif
    </div>

    <div class="footer">
      <p>&copy; {{ date('Y') }} {{ env('APP_NAME') }}. All rights reserved.</p>
      <p>This is an automated email, please do not reply.</p>
    </div>
  </div>
</body>
</html>





