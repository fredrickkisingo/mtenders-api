<?php

use Illuminate\Database\Seeder;
use App\Models\BidbondPricing;

class BidbondPricingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BidBondPricing::create([
        	'lower_bound' => 0,
        	'upper_bound' => 10000000,
        	'cost' => 1,
        	'charge_type' =>'fixed',
        	'discount' => 0, 
        	'user_group_id' => 1
        ]);

        BidBondPricing::create([
        	'lower_bound' => 0,
        	'upper_bound' => 10000000,
        	'cost' => 1,
        	'charge_type' => 'fixed',
        	'discount' => 0, 
        	'user_group_id' => 2
        ]);
    }
}
