<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class PerformancebondPricing extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'lower_bound', 'upper_bound', 'cost', 'charge_type', 'discount', 'user_group_id','timeline'
    ];

    const TYPES = [
        'fixed' => 'fixed',
        'percent' => 'percent'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function parse()
    {
        return [
            'id' => $this->id,
            'lower_bound' => $this->lower_bound,
            'upper_bound' => $this->upper_bound,
            'cost' => $this->cost,
            'timeline'=>$this->timeline,
            'charge_type' => $this->charge_type,
            'discount' => $this->discount,
            'user_group_id' => $this->user_group_id,
            'user_group' => $this->role ? $this->role->name : ''
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'user_group_id', 'id');
    }
}
