<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // $this->call(UsersTableSeeder::class);
        // $this->call(CompaniesTableSeeder::class);
        // $this->call(CounterpartiesSeeder::class);
        // $this->call(RolesSeeder::class);
        $this->call(BidbondPricingSeeder::class);
        // $this->call(SettingsSeeder::class);
        // $this->call(TemplatesTableSeeder::class);
    }
}
