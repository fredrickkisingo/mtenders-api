<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class BondTemplate extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'name', 'type', 'content'
    ];

    const PARAMS = [
        "Today's Date" => 'todays_date',
        'Procuring Entity Name' => 'counter_party_name',
        'Procuring Entity Postal Address' =>'counter_party_postal_address',
        'Procuring Entity Physical Address' =>'counter_party_physical_address',
        'Tender Addressee' => 'tender_addressee',
        'Tender Effective Date' =>'tender_effective_date',
        'Tender Expiry Date' => 'tender_expiry_date',
        'Tender Period Days' => 'tender_period_days',
        'Tender Number' => 'tender_number',
        'Tender Amount in Number' => 'tender_amount_number',
        'Tender Amount in Words' => 'tender_amount_words',
        'Tender Purpose' => 'tender_purpose',
        'Company Name' => 'company_name',
        'Company Postal Address' => 'company_postal_address',
        'BidBond Reference' => 'bidbond_reference',
        'Company Physical Address' => 'company_physical_address',
        'Bank Name' => 'bank_name',
        'Bank Physical Address' => 'bank_physical_address',
        'Bank Postal Address' => 'bank_postal_address',
        'Insurance Company Name' => 'insurance_company_name',
        'Insurance Company Physical Address' => 'insurance_company_physical_address',
        'Insurance Company Postal Address' => 'insurance_company_postal_address',
        'Signature 1' => 'signature1',
        'Signature 1 Name' => 'signature1_name',
        'Signature 1 Title' => 'signature1_title',
        'Signature 2' => 'signature2',
        'Signature 2 Name' => 'signature2_name',
        'Signature 2 Title' => 'signature2_title',
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function parse()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'content' => $this->content
        ];
    }
}
