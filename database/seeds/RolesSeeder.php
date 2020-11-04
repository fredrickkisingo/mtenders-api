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
            'permissions' => collect([])->toJson()
        ]);
    }
}
