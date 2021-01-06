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
        'Todays Date' => 'todays_date',
        'Counter Party Name' => 'counter_party_name',
        'Counter Party Postal Address' =>'counter_party_postal_address',
        'Tender Addressee' => 'tender_addressee',
        'Tender Effective Date' =>'tender_effective_date',
        'Tender Expiry Date' => 'tender_expiry_date',
        'Tender Number' => 'tender_number',
        'Tender Amount in Number' => 'tender_amount_number',
        'Tender Amount in Words' => 'tender_amount_words',
        'Tender Purpose' => 'tender_purpose',
        'Company Name' => 'company_name',
        'Company Postal Address' => 'company_postal_address',
        'BidBond Reference' => 'bidbond_reference'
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
