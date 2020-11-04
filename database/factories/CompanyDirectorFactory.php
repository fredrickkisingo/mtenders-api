<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\CompanyDirector;
use Faker\Generator as Faker;

$factory->define(CompanyDirector::class, function (Faker $faker) {
    return [
        'name' => $faker->name, 
        'email' => $faker->safeEmail, 
        'phone_number' => $faker->e164PhoneNumber, 
        'id_number' => mt_rand(10000000, 99999999)
    ];
});
