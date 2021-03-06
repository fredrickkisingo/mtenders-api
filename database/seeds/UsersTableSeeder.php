<?php

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'name' => 'admin user',
            'email' => 'superadmin@mtenders.com',
            'password' => Hash::make('finnacle'),
            'id_number' => '29314419',
            'phone_number' => '0718844831',
            'active' => 1,
            'phone_number_verified_at' => now(),
            'role_id' => 1,
            'active' => 1,
            'is_admin' => 1
        ]);
    }
}
