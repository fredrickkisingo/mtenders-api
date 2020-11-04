<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name', 'description', 'permissions'
    ];

    const PERMISSIONS = [
        'users.index', 'users.store', 'users.update', 'users.destroy',
        'roles.index', 'roles.store', 'roles.update', 'roles.destroy'
    ];

    public function parse()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'permissions' => $this->getPermissions(),
            'description' => $this->description
        ];
    }

    public function getPermissions()
    {
        $permissions = collect(json_decode($this->permissions));

        if($permissions->contains('*')) {
            return self::PERMISSIONS;
        }

        return $permissions;
    }

    public static function format($permissions)
    {
        return collect($permissions)->map(function($permission) {
            $structure = explode('.', $permission);

            if(isset($structure[1])) {
                return [
                    'name' => $structure[1] . ' ' . $structure[0],
                    'value' => $permission
                ];
            }

            return [
                'name' => $structure[0],
                'value' => $permission
            ];
        });
    }
}
