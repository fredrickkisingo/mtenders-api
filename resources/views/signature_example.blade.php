<!-- Example of how to include signatures in bidbond and performancebond templates -->

<!-- Add this section at the end of your template content, before the @endsection tag -->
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
