<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class Counterparty extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'name', 'unique_id', 'physical_address', 'postal_address', 'category'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }
}
