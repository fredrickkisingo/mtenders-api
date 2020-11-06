<html>
<head>
  <title>{{env('APP_NAME')}} Quote</title>
  <link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
</head>
<body>

<h3 style="color: #111">Dear Customer,</h3>

<p style="color: #111">We have received your password reset request. </p>
<p style="color: #faa51d">Click on the link below to recover your account.</p>

<div style="margin: auto;">



  <br>

  <a href="{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}" class="btn btn-primary"><strong>Recover your account</strong></a>

  <br>
  

  Or paste the following link in your browser
  <br>

  <a href="{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}" class="btn btn-primary"><strong>{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}</strong></a>


  <br>
  <span style='color:#faa51d; font-weight:bold; font-size:15px;'>
    Kind Regards,
    <br>
    {{env('APP_NAME')}} Customer Experience Team, 
    <br>

    <strong>Website: <i>{{ env('APP_NAME') }} </i></strong><br>
  
  </span>
</div>

</body>
</html>





