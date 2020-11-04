<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;

class CompanyDirector extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'name', 'email', 'phone_number', 'id_number', 'unique_id', 'company_id'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }
}
