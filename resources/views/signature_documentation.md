# Implementing E-Signatures in Bidbond and Performancebond Templates

This document explains how to implement e-signatures in your bidbond and performancebond templates.

## Overview

The system now supports adding up to two signatures to bidbond and performancebond templates. Each signature includes:

1. The signature image
2. The name of the signatory
3. The title of the signatory

## Available Variables

The following variables are available in your templates:

- `signature1`: URL or data URI of the first signature image
- `signature1_name`: Name of the first signatory
- `signature1_title`: Title of the first signatory
- `signature2`: URL or data URI of the second signature image
- `signature2_name`: Name of the second signatory
- `signature2_title`: Title of the second signatory

## Implementation Example

To add signatures to your template, add the following code at the end of your template content, before the `@endsection` tag:

```html
<div class="signatories">
    @if(!empty($signature1))
    <div class="float-left">
        <img src="{{ $signature1 }}" alt="Signature 1">
        <p><strong>{{ $signature1_name }}</strong></p>
        <p>{{ $signature1_title }}</p>
    </div>
    @endif
    
    @if(!empty($signature2))
    <div class="float-right">
        <img src="{{ $signature2 }}" alt="Signature 2">
        <p><strong>{{ $signature2_name }}</strong></p>
        <p>{{ $signature2_title }}</p>
    </div>
    @endif
    
    <!-- Clear the floats -->
    <div style="clear: both;"></div>
</div>
```

This code will display the signatures side by side, with the first signature on the left and the second signature on the right. If a signature is not provided, it will not be displayed.

## Styling

The signatures are styled using the `.signatories` class, which is already defined in the `bond-templates.blade.php` layout. The default styling includes:

- A margin-top of 50px to separate the signatures from the content
- A height of 50px for the signature images
- Float left and float right for the signatures to display them side by side

You can customize the styling by modifying the CSS in the `bond-templates.blade.php` layout.

## Adding Signatures to Bonds

Signatures can be added to bonds through the API or the admin interface. The signature fields are stored in the `bidbonds` and `performancebonds` tables, and are passed to the templates when rendering.
