<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class PerformancebondPricing extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'lower_bound', 'upper_bound', 'cost', 'charge_type', 'discount', 'user_group_id'
    ];

    const TYPES = [
        'fixed' => 'fixed',
        'percent' => 'percent'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }
}
