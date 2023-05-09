<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Agent extends Model
{
    protected $fillable = [
        'name', 'email','user_id', 'phone', 'referral_code'
    ];

    public function referals(){
        return $this->hasMany('App\Referral', 'agent_id');
    }
}
