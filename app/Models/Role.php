<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name', 'description', 'permissions'
    ];

    protected $table='roles';

    const PERMISSIONS = [
        'users.view', 'users.store', 'users.update', 'users.destroy',
        'roles.view', 'roles.store', 'roles.update', 'roles.destroy',
        'bidbonds.view', 'bidbonds.store', 'bidbonds.update', 'bidbonds.destroy', 'bidbonds.upload',
        'performancebonds.view', 'performancebonds.store', 'performancebonds.update', 'performancebonds.destroy', 'performancebonds.upload',
        'counterparties.view', 'counterparties.store', 'counterparties.update', 'counterparties.destroy',
        'bidbond_pricing.view', 'bidbond_pricing.store', 'bidbond_pricing.update', 'bidbond_pricing.destroy',
        'performancebond_pricing.view', 'performancebond_pricing.store', 'performancebond_pricing.update', 'performancebond_pricing.destroy',
        'companies.view', 'companies.store', 'companies.update', 'companies.destroy',
        'bond_templates.view', 'bond_templates.store', 'bond_templates.update', 'bond_templates.destroy',
        'quotes.view', 'quotes.store', 'quotes.update', 'quotes.destroy',
        'settings.view', 'settings.update',
        'bidbonds.download-preview', 'performancebonds.download-preview','banks.create', 'banks.view', 'banks.update', 'banks.destroy','banks.store',
        'insurance-companies.create', 'insurance-companies.view', 'insurance-companies.update', 'insurance-companies.destroy','insurance-companies.store',
        'signatures.index','signatures.create','signatures.view','signatures.store','signatures.update','signatures.destroy',
        'admin_referrals.view',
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
            return collect(self::PERMISSIONS);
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
