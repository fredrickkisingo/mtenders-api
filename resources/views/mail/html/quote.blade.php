<html>
<head>
  <title>{{env('APP_NAME')}}</title>
  <style>
    body {
      background: #ddd;
      font-family: sans;
    }

    .content {
      background: #fff;
      width: 60%;
      margin: 0 auto;
      padding: 20px;
      border-radius: 10px;
    }

    table {
      width: 100%;
      border-top: solid 1px #ddd;
      border-left: solid 1px #ddd;
      margin-top: 3rem;
      margin-bottom: 3rem;
    }

    table td {
      padding: 10px;
      border-bottom: solid 1px #ddd;
      border-right: solid 1px #ddd;
    }

    table td.strong {
      width: 20%;
      font-weight: 700;
    }

    table td span {
      font-size: 12px;
      margin-right: 5px;
    }

    table td span.total {
      font-size: 18px;
      font-weight: 700;
    }

    .logo {
      margin-top: 2rem;
      text-align: center;
      margin-bottom: 1rem;
    }

    h3 {
      font-weight: 900;
    }

    .btn {
      margin-top: 2rem;
      margin-bottom: 4rem;
    }

    .btn a {
      background: #009245;
      padding: 10px 20px;
      color: #fff;
      text-decoration: none;
    }

    .red {
      color: red;
    }

    a {
      text-decoration: none;
    }

    .footer {
      font-family: monospace;
      margin-top: 3rem;
      padding-top: 1rem;
      border-top: solid 1px #ddd;
    }
  </style>
</head>

<body>
  <div class="logo">
    <img src="{!! asset('/logo.png') !!}" alt="logo">
  </div>

  <div class="content">
    <h3 class="red">Dear Customer,</h3>
    <p>Thank you for your interest in our products. Your {{ $quote->type == 'bidbond' ? 'Bid Bond' : 'Performance Bond' }} quote is:</p>
    <table>
      <tbody>
        <tr>
          <td class="strong">Total Requested Amount :</td>
          <td><span>KES</span>{{ number_format($quote->amount) }}</td>
        </tr>
        <tr>
          <td class="strong">Valid For:</td>
          <td>{{ $quote->tenure }}</td>
        </tr>
        <tr>
          <td class="strong">Procuring Entity: </td>
          <td>{{ $quote->counterparty->name }}</td>
        </tr>
        @if($quote->type == 'performancebond')
        <tr>
          <td class="strong">Performance Bond Charge: </td>
          <td><span>KES</span>{{ number_format($quote->performancebond_charge) }}</td>
        </tr>
        <tr>
          <td class="strong">Cash Cover:</td>
          <td><span>KES</span>{{ number_format($quote->cash_cover) }}</td>
        </tr>
        @endif
        <tr>
          <td class="strong">Total Cost: </td>
          <td><span>KES</span><span class="total">{{ number_format($quote->charge) }}</span></td>
        </tr>
      </tbody>
    </table>
    <div class="btn"><a href="{!! env('WEBAPP_URL') !!}/login" class="btn" target="blank"><strong>Get your {{ $quote->type == 'bidbond' ? 'Bid Bond' : 'Performance Bond' }} Now</strong></a></div>
    <div class="footer">
      <p>Kind Regards,</p>
      <p>{{env('APP_NAME')}} Customer Experience Team</p>
      <p><strong>Website: <a href="{!! env('WEBAPP_URL') !!}" target="_blank" class="red">{{ env('APP_NAME') }} </a></strong><p>
      <p><strong>Call Us: </strong>0795717522 / 0722169672</p>
    </div>
  </div>

</body>
</html>





