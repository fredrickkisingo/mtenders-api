<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Referral;

class Employee extends Model
{
    protected $fillable = [
        'name', 'email', 'user_id', 'phone', 'referral_code'
    ];

    public function referrals(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Referral::class, 'employee_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
