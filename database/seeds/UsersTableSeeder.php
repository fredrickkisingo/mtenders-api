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
            'email' => 'admin@mtenders.com',
            'password' => Hash::make('password'),
            'id_number' => '29314419',
            'phone_number' => '0714995379',
            'active' => 1,
            'phone_number_verified_at' => now(),
            'role_id' => 1,
            'active' => 1,
            'is_admin' => 1
        ]);

        User::create([
            'name' => 'sam',
            'email' => 'roksta21@gmail.com',
            'password' => Hash::make('roksta'),
            'id_number' => '29314419',
            'phone_number' => '0714995379',
            'active' => 1,
            'phone_number_verified_at' => now(),
            'active' => 1,
            'is_admin' => 0
        ]);
    }
}
