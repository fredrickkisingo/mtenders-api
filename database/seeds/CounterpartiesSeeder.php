<?php

use Illuminate\Database\Seeder;
use App\Models\Counterparty;

class CounterpartiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Counterparty::class, 10)->create();
    }
}
