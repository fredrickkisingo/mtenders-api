<!DOCTYPE html>
<html>
<head>
    <title>MTENDERS TEMPORARY PASSWORD</title>
</head>
<body>
    <div>

        <p>Hello {{ $password['user_name'] }},</p>
        <p>You have been registered to our platform under the role of {{$password['role_name']}}.</p>
        <p>Your credentials are:
            Email: {{$password['email']}},
            Password: {{$password['password']}}.</p>

        <p>Best regards,</p>
        <p>{{env('APP_NAME')}}</p>
    </div>
</body>
</html>
