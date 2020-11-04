<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Counterparty;;
use Faker\Generator as Faker;

$factory->define(Counterparty::class, function (Faker $faker) {
    $items = ['parastatal', 'county', 'private_company', 'ngo'];

    return [
        'name' => $faker->name, 
        'physical_address' => $faker->address, 
        'postal_address' => $faker->address,
        'category' => $items[array_rand($items)]
    ];
});
