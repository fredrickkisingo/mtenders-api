<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class Performancebond extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'tender_id', 'charge', 'indemnity_cost', 'excise_duty', 'total', 'template_id', 'created_by'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function template()
    {
        return $this->belongsTo(BondTemplate::class, 'template_id', 'id');
    }

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
