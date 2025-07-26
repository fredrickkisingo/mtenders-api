<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\GeneratesUniqueId;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use GeneratesUniqueId;

    protected $fillable = [
        'name', 'crp', 'email', 'phone_number', 'physical_address', 'postal_address', 'unique_id', 'status', 'user_id'
    ];

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function directors()
    {
        return $this->hasMany(CompanyDirector::class);
    }

    /**
     * @return HasMany
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(CompanyAttachment::class);
    }

    public function parse()
    {
        return [
            'name' => $this->name,
            'crp' => $this->crp,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'unique_id' => $this->unique_id,
            'id' => $this->id,
        ];
    }

    public function fullInfo(): array
    {
        return [
            'name' => $this->name,
            'crp' => $this->crp,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'unique_id' => $this->unique_id,
            'physical_address' => $this->physical_address,
            'postal_address' => $this->postal_address,
            'status' => $this->status,
            'id' => $this->id,
            'directors' => $this->getDirectors(),
            'attachments' => $this->getAttachments()
        ];
    }

    public function getDirectors()
    {
        return $this->directors;
    }

    public function getAttachments()
    {
        return $this->attachments->map(function($file) {
            return [
                'id' => $file->id,
                'name' => $file->name,
                'path' => asset($file->path),
                'file_url'=>$file->file_url
            ];
        });
    }

    public function scopeFilter($query)
    {
        if(! auth()->user()->is_admin) {
            return $query->where('user_id', auth()->id());
        }

        return $query;
    }
}
