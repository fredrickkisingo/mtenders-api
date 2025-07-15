<!DOCTYPE html>
<html>
<head>
    <title>MTENDERS TEMPORARY PASSWORD</title>
</head>
<body>
    <div>
      
        <p>Hello {{ $credentials['user_name'] }},</p>
        <p>Your One Time Password(OTP) is {{$credentials['code']}}.</p>
        <p>Best regards,</p>
        <p>MTENDERS</p>
    </div>
</body>
</html>
