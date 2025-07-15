<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quote extends Model
{
    protected $fillable = [
        'email', 'tenure', 'amount', 'charge', 'counterparty_id', 'type', 'phone_number', 'performancebond_charge', 'cash_cover', 'bank_id', 'insurance_company_id'
    ];

    protected $dates = [
        'created_at'
    ];

    public function counterparty()
    {
        return $this->belongsTo(Counterparty::class);
    }

    public function parse()
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'tenure' => $this->tenure,
            'amount' => $this->amount,
            'charge' => $this->charge,
            'counterparty' => $this->counterparty->name,
            'type' => $this->type,
            'created_at' => $this->created_at->format('Y m d'),
            'phone_number' => $this->phone_number,
            'bank_id' => $this->bank_id,
            'insurance_company_id' => $this->insurance_company_id
        ];
    }

    public function scopeFilter($query)
    {
        if(! auth()->user()->is_admin) {
            return $query->where('email', auth()->user()->email);
        }

        return $query;
    }
}
