<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    protected $fillable = [
        'user_id', 'agent_id', 'referral_code'
    ];
    
    public function agent()
    {
        return $this->belongsTo(Agent::class);
    }
    
}
