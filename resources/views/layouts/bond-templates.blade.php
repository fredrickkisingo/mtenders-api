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
            margin-top: 50px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .signatory-row {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
        }

        .signatory-title {
            width: 50%;
            font-size: 14px;
            font-weight: bold;
            text-align: left;
        }

        .signatory-signature {
            width: 45%;
            text-align: center;
        }

        .signatory-signature img {
            max-height: 50px;
            width: auto;
            display: block;
            margin: 0 auto;
        }


        .signature-line {
            width: 100%;
            height: 1px;
            background-color: #000;
            margin-top: 5px;
        }


        .qr-code {
            /*margin-top: 60px;*/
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

{{-- Signatories --}}
@if(!empty($signature1) || !empty($signature2))
    <div class="signatories">
        @if(!empty($signature1))
            <div class="signatory-row">
                <div class="signatory-title">
                    <p>{{ $signature1_title }}</p>
                </div>
                <div class="signatory-signature">
                    @if(file_exists($signature1))
                        <img src="{{ $signature1 }}" alt="Signature 1" style="height: auto; max-height: 80px; width: auto;">
                    @else
                        <img src="{{ asset($signature1) }}" alt="Signature 1" style="height: auto; max-height: 80px; width: auto;">
                    @endif
                    <div class="signature-line"></div>
                </div>
            </div>
        @endif

        @if(!empty($signature2))
            <div class="signatory-row">
                <div class="signatory-title">
                    <p>{{ $signature2_title }}</p>
                </div>
                <div class="signatory-signature">
                    @if(file_exists($signature2))
                        <img src="{{ $signature2 }}" alt="Signature 2" style="height: auto; max-height: 80px; width: auto;">
                    @else
                        <img src="{{ asset($signature2) }}" alt="Signature 2" style="height: auto; max-height: 80px; width: auto;">
                    @endif
                    <div class="signature-line"></div>
                </div>
            </div>
        @endif
    </div>
@endif
@if(isset($qr_code_url))
    <div class="qr-code">
        <p>Scan to verify authenticity</p>
        <img src="{{ $qr_code_url }}" alt="QR Code for verification">
    </div>
@endif
</body>
</html>
