<?php

use Illuminate\Database\Seeder;
use App\Models\BondTemplate;
use Symfony\Component\DomCrawler\Crawler;
use Illuminate\Support\Facades\File;

class TemplatesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->generateDefaultPerformancebondTemplate();
        $this->generateDefaultBidbondTemplate();
    }

    public function generateDefaultPerformancebondTemplate()
    {
        $content_1 = '<p>{{ $todays_date }},</p>
            <p><strong>{{ $tender_addressee }},</strong></p>
            <p><strong>{{ $counter_party_name }},</strong></p>
            <p><strong>{{ $counter_party_postal_address }},</strong></p>
            <p>Dear Sir/Madam,</p>
            <p><span style="text-decoration: underline;"><strong>BID BOND NO: {{ $bidbond_reference }}</strong></span></p>
            <p>Whereas {{ $company_name }} of P.O. Box {{ $company_postal_address }} (hereinafter called “the<br>tenderer) has submitted its tender dated {{ $tender_effective_date }} for the{{ $tender_purpose }} Tender No.{{ $tender_number }} (hereinafter called "The Tender");</p>
            <p>KNOW ALL PEOPLE by these presents that we a Bank Kenya of Nairobi,Kenya having our registered office at P.O. Box 1, Nairobi, (hereinafter called “the Bank”) are bound unto, {{ $counter_party_name }} P.O. Box {{ $counter_party_postal_address }}, (hereinafter called<br>"the Procuring entity"), in the sum of Kes. {{ $tender_amount_number }} (Kenya Shillings {{ $tender_amount_words }} Only) for which payment well and truly to be made to you, the Bank binds itself, its successors and assigns by these presents.</p>
            <p>Signed by the said Bank this {{ $todays_date }}.</p>
            <p><strong>THE CONDITIONS</strong> of this obligation are:-</p>
            <ol>
            <li>If the tenderer withdraws its Tender during the period of tender validity specified by the tenderer on the Tender Form; or</li>
            <li>If the tenderer, having been notified of the acceptance of his Tender by the Procuring entity during the period of tender validity:
            <ol style="list-style-type: lower-alpha;">
            <li>Fails or refuses to execute the Contract Form, if required; or</li>
            <li>Fails or refuses to furnish the Performance Security in accordance with the Instructions to Tenderers;</li>
            </ol>
            </li>
            </ol>
            <p>We undertake to pay the Procuring entity up to the above amount upon receipt of its first written demand without the Procuring entity having to substantiate its demand, provided that in its demand the Procuring entity will note that the amount claimed by it is due to it, owing to the occurrence of one or both of the two conditions, specifying the occurred condition or conditions.</p>
            <p>This Guarantee is valid from {{ $tender_effective_date }} and will remain in force up to and including the closure of business on {{ $tender_expiry_date }} 3.00 p.m. (expiry date and time). Any demand in respect of this Guarantee should reach the Bank not later than the above expiry date and time. Upon expiry this Guarantee automatically becomes NULL and VOID whether original is returned to us<br>for cancellation or not and any claim or statement received after expiry shall be ineffective.</p>';

        $template = BondTemplate::create([
            'name' => 'default',
            'type' => 'performancebond'
        ]);

        $this->generatePerformancebondTemplate($content_1, $template->unique_id);
    }

    protected function generatePerformancebondTemplate($content, $name)
	{
		str_replace("@extends('layouts.bidbond')", "", $content);
		str_replace("@section('content')", "", $content);
		str_replace( "@endsection", "", $content);
		$bidbond_content = "@extends('layouts.bond-templates') @section('content')" . $content . "@endsection";
		$bidbond_html = new Crawler($bidbond_content);

		$bidbond_file_path = resource_path() . '/views/performancebond_templates/' . $name . '.blade.php';

		File::put( $bidbond_file_path, $bidbond_html->html());
	}

    public function generateDefaultBidbondTemplate()
    {
        $content_1 = '<p>{{ $todays_date }},</p>
            <p><strong>{{ $tender_addressee }},</strong></p>
            <p><strong>{{ $counter_party_name }},</strong></p>
            <p><strong>{{ $counter_party_postal_address }},</strong></p>
            <p>Dear Sir/Madam,</p>
            <p><span style="text-decoration: underline;"><strong>BID BOND NO: {{ $bidbond_reference }}</strong></span></p>
            <p>Whereas {{ $company_name }} of P.O. Box {{ $company_postal_address }} (hereinafter called “the<br>tenderer) has submitted its tender dated {{ $tender_effective_date }} for the{{ $tender_purpose }} Tender No.{{ $tender_number }} (hereinafter called "The Tender");</p>
            <p>KNOW ALL PEOPLE by these presents that we a Bank Kenya of Nairobi,Kenya having our registered office at P.O. Box 1, Nairobi, (hereinafter called “the Bank”) are bound unto, {{ $counter_party_name }} P.O. Box {{ $counter_party_postal_address }}, (hereinafter called<br>"the Procuring entity"), in the sum of Kes. {{ $tender_amount_number }} (Kenya Shillings {{ $tender_amount_words }} Only) for which payment well and truly to be made to you, the Bank binds itself, its successors and assigns by these presents.</p>
            <p>Signed by the said Bank this {{ $todays_date }}.</p>
            <p><strong>THE CONDITIONS</strong> of this obligation are:-</p>
            <ol>
            <li>If the tenderer withdraws its Tender during the period of tender validity specified by the tenderer on the Tender Form; or</li>
            <li>If the tenderer, having been notified of the acceptance of his Tender by the Procuring entity during the period of tender validity:
            <ol style="list-style-type: lower-alpha;">
            <li>Fails or refuses to execute the Contract Form, if required; or</li>
            <li>Fails or refuses to furnish the Performance Security in accordance with the Instructions to Tenderers;</li>
            </ol>
            </li>
            </ol>
            <p>We undertake to pay the Procuring entity up to the above amount upon receipt of its first written demand without the Procuring entity having to substantiate its demand, provided that in its demand the Procuring entity will note that the amount claimed by it is due to it, owing to the occurrence of one or both of the two conditions, specifying the occurred condition or conditions.</p>
            <p>This Guarantee is valid from {{ $tender_effective_date }} and will remain in force up to and including the closure of business on {{ $tender_expiry_date }} 3.00 p.m. (expiry date and time). Any demand in respect of this Guarantee should reach the Bank not later than the above expiry date and time. Upon expiry this Guarantee automatically becomes NULL and VOID whether original is returned to us<br>for cancellation or not and any claim or statement received after expiry shall be ineffective.</p>';

        $template = BondTemplate::create([
            'name' => 'default',
            'type' => 'bidbond'
        ]);

        $this->generateBidbondTemplate($content_1, $template->unique_id);
    }

    protected function generateBidbondTemplate($content, $name)
	{
		str_replace("@extends('layouts.bidbond')", "", $content);
		str_replace("@section('content')", "", $content);
		str_replace( "@endsection", "", $content);
		$bidbond_content = "@extends('layouts.bond-templates') @section('content')" . $content . "@endsection";
		$bidbond_html = new Crawler($bidbond_content);

		$bidbond_file_path = resource_path() . '/views/bidbond_templates/' . $name . '.blade.php';

		File::put( $bidbond_file_path, $bidbond_html->html());
	}
}
