<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <title>Bid Bond Document</title>
        <style>
            .nic-logo {
                text-align: center;
                margin-bottom: 20px;
            }
            .nic-logo img {
                height: 100px;
                background: #246fb6;
            }

            .header {
            }
            .header .text-blue {
                color: #246fb6;
                font-size: 14px;
            }
            .header .text-blue .fa {
                font-size: 5px;
            }
            .header h3 {
                margin-top: 20px;
                font-size: 18px;
            }

            .signatories {
                display: block;
                margin-top: 50px;
            }
            .signatories .float-right {
                float: right;
            }
            .signatories .float-left {
                float: left;
            }
            .signatories img {
                height: 50px;
            }

            .qr-code {
                text-align: center;
                display: block;
            }
            p {
                margin-bottom: 5px;
                font-size: 14px;
            }
        </style>
    </head>

    <body>
        <div class="header">
            @yield('content')
        </div>

        @if(isset($qr_code_url))
        <div class="qr-code">
            <p>Scan to verify authenticity</p>
            <img src="{{ $qr_code_url }}" alt="QR Code for verification">
        </div>
        @endif
    </body>
</html>
