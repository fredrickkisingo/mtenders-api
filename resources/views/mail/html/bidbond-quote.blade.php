<html>
<head>
  <title>{{env('APP_NAME')}} Quote</title>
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
</style>



</head>
<body>

<h3 style="color: #111">Dear Customer,</h3>

<p style="color: #111">Thank you for your interest in our products. </p>
<p style="color: #faa51d">Please find the quotation below:</p>

<div style="margin: auto;">


<table class="table table-bordered" id="quotation">
  <tbody>
    <tr>
      <th>Total Requested Amount (kes): </th>
      <td>{{ number_format($quote->amount) }}</td>
    </tr>
     <tr>
      <th>Valid For: </td>

      <td>{{  $quote->tenure }} DAYS</td>
    </tr>
    <tr>
      <th>Procuring Entity: </td>

      <td>{{  $quote->counterparty->name }}</td>
    </tr>
    <tr>
      <th>Total Cost (kes): </td>
      <td>{{  number_format($quote->charge) }}</td>
    </tr>
  </tbody>
</table>

<br>

<a href="{!! env('WEBAPP_URL') !!}" style="padding: 10px; margin:auto; margin-top: 20px; margin-left: 65px"><strong>Get Your Bidbond Now</strong></a>

 <br><br>
  <span style='color:#faa51d; font-weight:bold; font-size:15px;'>
  Kind Regards,<br>
  {{env('APP_NAME')}} Customer Experience Team, <br>
    <br>
    0795717522 / 0722169672

  <strong>Website: <i>{{ env('APP_NAME') }} </i></strong><br>
  
  </span>
</div>
</body>
</html>





