<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Company;
use Faker\Generator as Faker;
use Illuminate\Support\Str;

$factory->define(Company::class, function (Faker $faker) {
    $items = ["approved", "pending", "rejected"];

    return [
        'name' => $faker->unique()->company,
        'crp' => Str::random(6),
        'email' => $faker->unique()->safeEmail,
        'phone_number' => $faker->e164PhoneNumber,
        'physical_address' => $faker->address,
        'postal_address' => rand(1, 999),
        'paid' => random_int(0, 1),
        'status' => $items[array_rand($items)]
    ];
});
