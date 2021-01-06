<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class Tender extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'number', 'purpose', 'addressee', 'effective_date', 'amount', 'period', 'company_id', 'counterparty_id'
    ];

    protected $dates = [
        'effective_date'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function counterparty()
    {
        return $this->belongsTo(Counterparty::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function expiry()
    {
        return $this->effective_date->addDays($this->period)->format('jS F Y');
    }
}