<?php

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::create([
            'option' => 'indemnity_cost',
            'value' => 1000
        ]);

        Setting::create([
            'option' => 'cr12_search_cost',
            'value' => 650
        ]);
    }
}
