<html>
<head>
  <title>{{env('APP_NAME')}} Password Reset</title>
  <style>
    body {
      background: #ddd;
      font-family: monospace;
    }

    .content {
      background: #fff;
      width: 70%;
      margin: 0 auto;
      padding: 20px;
      border-radius: 10px;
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
  </style>
</head>

<body>
  <div class="logo">
      <img src="{!! asset('/logo.png') !!}" alt="logo">
    </div>
  <div class="content">
    <h3>Dear Customer,</h3>
    <p>We have received your password reset request. </p>
    <p>Click on the link below to recover your account.</p>
    <div>
      <div class="btn"><a href="{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}" class="btn" target="blank"><strong>Recover your account</strong></a></div>
      <p>Or paste the following link in your browser</p>
      <p><a href="{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}"><strong>{!! env('WEBAPP_URL') !!}/recover-account/{!! $token !!}</strong></a></p>
      <br>
      <br>
      <span>
        <p>Kind Regards,</p>
        <p>{{env('APP_NAME')}} Customer Experience Team</p>
        <p><strong>Website: <a href="{!! env('WEBAPP_URL') !!}" target="_blank">{{ env('APP_NAME') }} </a></strong><p>
        <p>0795717522 / 0722169672</p>
      </span>
    </div>
  </div>

</body>
</html>





