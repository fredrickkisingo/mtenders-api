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

        .signatories-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signatory-cell {
            width: 50%;
            vertical-align: top;
            padding: 10px;
            margin-top:10px;
        }


        .signature-container {
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }

        .signatory-name {
            font-weight: bold;
            font-size: 14px;
            margin-right: 20px;
            text-align: left;
            width: 30%;
        }

        .signatory-image {
            max-height: 60px;
            margin-left: 190px;
            width: 50%;
        }

        .signature-line {
            width: 50%;
            height: 1px;
            background-color: #000;
            margin: 10px auto 0 auto;
        }
        .image-container{
            margin-left: 15px;
        }

        .qr-code {
            margin-top: 5px;
            text-align: center;
            clear: both;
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

{{-- Signatories Section --}}
{{-- Signatories --}}
{{-- Signatories --}}
@if(!empty($signature1) || !empty($signature2))
    <table class="signatories-table">
        <tr>
            @if(!empty($signature1))
                <td class="signature-1 signatory-cell">
                    <div class="signature-container">
                        <div class="signatory-name">{{ $signature1_name }}</div>
                        <div class="image-container">
                            @if(!empty($signature1))
                                <img src="{{ $signature1 }}" class="signatory-image" alt="Signature 1">
                            @else
                                <div style="height: 60px; width: 60%;"></div>
                            @endif
                        </div>
                    </div>
                    <div class="signature-line"></div>
                </td>
            @endif
        </tr>
        <tr>
            @if(!empty($signature2))
                <td class="signatory-cell">
                    <div class="signature-container">
                        <div class="signatory-name">{{ $signature2_name }}</div>
                        <div class="image-container">
                            @if(!empty($signature2))
                                <img src="{{ $signature2 }}" class="signatory-image" alt="Signature 2">
                            @else
                                <div style="height: 60px; width: 60%;"></div>
                            @endif
                        </div>
                    </div>
                    <div class="signature-line"></div>
                </td>
            @endif
        </tr>
    </table>
@endif

{{-- QR Code --}}
@if(isset($qr_code_url))
    <div class="qr-code">
        <p>Scan to verify authenticity</p>
        <img src="{{ $qr_code_url }}" alt="QR Code for verification">
    </div>
@endif
</body>
</html>
