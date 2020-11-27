<?php

use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\CompanyDirector;

class CompaniesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        factory(Company::class, 10)->make()->each(function($company) {
            $company->user_id = mt_rand(0, 1) ? 1 : 2;
            $company->save();

            factory(CompanyDirector::class, mt_rand(0, 7))->make()->each(function($director) use($company) {
                $director->company_id = $company->id;

                $director->save();
            });
        });
    }
}
