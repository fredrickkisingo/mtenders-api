@extends('layouts.bond-templates') @section('content')<p>{{ $todays_date }}</p>
<p><strong>&nbsp;</strong></p>
<p><strong>The Ag. Chief Executive Officer/Commission Secretary,</strong></p>
<p><strong>Independent Electoral and Boundaries Commission (IEBC)</strong></p>
<p><strong>P.O. BOX 45371-00100,</strong></p>
<p><strong>NAIROBI, KENYA</strong></p>
<p><strong>&nbsp;</strong></p>
<p><strong>&nbsp;</strong></p>
<p>Dear Sir/Madam,</p>
<p>&nbsp;</p>
<p><strong>RE: TENDER NO: {{ $tender_number }}, TENDER NAME: {{ $tender_purpose }}</strong></p>
<p>WHEREAS <strong>{{ $company_name }}&nbsp;</strong>of <strong>P.O. BOX {{ $company_postal_address }} </strong>(hereinafter called &ldquo;the Tenderer&rdquo;) has submitted its tender dated <strong>{{ $tender_effective_date }</strong>}<strong>&nbsp;</strong>for<strong> {{ $tender_purpose }}. </strong>Tender No<strong>. {{ $tender_number }} </strong>(Hereinafter called &ldquo;<em>The Tender</em>&rdquo;).</p>
<p>&nbsp;</p>
<p>KNOW ALL PEOPLE by these presents that WE <strong>FAMILY BANK LIMITED of P.O. Box 74145-00200, Nairobi </strong>having our registered office at<strong> FAMILY BANK TOWERS, 6th Floor, Muindi Mbingu Street </strong>(hereinafter called &ldquo;the Bank&rdquo;),are bound unto <strong>Independent Electoral and Boundaries Commission (IEBC) </strong>(hereinafter called the &ldquo;Procuring entity&rdquo;) in the sum of<strong> Kenya Shilling: {{ $tender_amount_number }} (Kenya Shillings {{ $tender_amount_words }}</strong>&nbsp;for which payment well and truly to be made to the said Procuring Entity, the Bank binds itself, its successors and assigns by these presents<strong>.</strong></p>
<p>Sealed with the Common Seal of the said Bank this <strong>{{ $todays_date }}</strong></p>
<p>&nbsp;</p>
<p><strong>THE CONDITIONS</strong> of this obligation are:</p>
<ol>
<li>If the tenderer withdraws its Tender during the period of tender validity specified by the tenderer on the Tender Form; or</li>
<li>If the Tenderer, having been notified of the acceptance of its Tender by the Procuring entity during the period of tender validity,&nbsp;</li>
<li>Fails or refuses to execute the Contract Form, if required; or</li>
<li>Fails or refuses to furnish the Performance Security, in accordance with the Instructions to tenderers;</li>
</ol>
<p>&nbsp;</p>
<p>We undertake to pay to Procuring entity up to the above amount upon receipt of its first written demand, without the Procuring entity having to substantiate its demand, provided that in its demand the Procuring entity will note that the amount claimed by it is due to it, owing to the occurrence of one or both of the two conditions, specifying the occurred condition or conditions.</p>
<p>&nbsp;</p>
<p>This tender guarantee will remain in force up to and including Thirty (30) days after the period of tender validity, and any demand in respect thereof should reach the Bank not later than the above date <strong>{{ $tender_expiry_date }}</strong></p>@endsection
