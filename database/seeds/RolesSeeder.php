<?php

use Illuminate\Database\Seeder;
use App\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name' => 'superadmin', 
            'description' => 'superadmin', 
            'permissions' => collect(['*'])->toJson()
        ]);

        Role::create([
            'name' => 'customer', 
            'description' => 'customer', 
            'permissions' => collect([
                'bidbonds.view', 'bidbonds.store', 'bidbonds.update', 'bidbonds.destroy',
                'performancebonds.view', 'performancebonds.store', 'performancebonds.update', 'performancebonds.destroy',
                'companies.view', 'companies.store', 'companies.update', 'companies.destroy',
                'bond-templates.view'
            ])->toJson()
        ]);
    }
}
