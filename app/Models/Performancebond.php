<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Performancebond extends Model
{
    protected $fillable = [
        'tender_id', 'charge', 'indemnity_cost', 'excise_duty', 'total', 'template_id', 'created_by', 'unique_id', 'paid', 'status', 'document','bank_id', 'insurance_company_id',
        'signature1', 'signature1_name', 'signature1_title', 'signature2', 'signature2_name', 'signature2_title'
    ];

    public function template()
    {
        return $this->belongsTo(BondTemplate::class, 'template_id', 'id');
    }

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }

    public function scopeFilter($query)
    {
        if(! auth()->user()->is_admin) {
            return $query->where('created_by', auth()->id());
        }

        return $query;
    }
}
