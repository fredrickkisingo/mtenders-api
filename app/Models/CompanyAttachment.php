<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CompanyAttachment extends Model
{
    protected $fillable = [
        'company_id', 'path', 'name'
    ];
    protected $appends = ['file_url'];

    public function getFileUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
