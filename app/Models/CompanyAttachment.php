<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAttachment extends Model
{
    protected $fillable = [
        'company_id', 'path', 'name'
    ];
}
