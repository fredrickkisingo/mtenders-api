<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class Signature extends Model
{
    protected $fillable = [
        'title', 'path', 'type'
    ];

    public function getFileUrlAttribute()
    {
        return URL::temporarySignedRoute(
            'api.v1.dashboard.signatures.file.signed',
            now()->addMinutes(30),
            ['sig' => $this->id]
        );
    }

}
