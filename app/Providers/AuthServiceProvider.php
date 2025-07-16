<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        'App\Models\Company' => 'App\Policies\CompanyPolicy',
        'App\Models\Bidbond' => 'App\Policies\BidbondPolicy',
        'App\Models\Performancebond' => 'App\Policies\PerformancebondPolicy',
        'App\Models\BidbondPricing' => 'App\Policies\BidbondPricingPolicy',
        'App\Models\BondTemplate' => 'App\Policies\BondTemplatePolicy',
        'App\Models\Counterparty' => 'App\Policies\CounterpartyPolicy',
        'App\Models\PerformancebondPricing' => 'App\Policies\PerformancebondPricingPolicy',
        'App\Models\Quote' => 'App\Policies\QuotePolicy',
        'App\Models\Role' => 'App\Policies\RolePolicy',
        'App\Models\User' => 'App\Policies\UserPolicy',
        'App\Models\Setting' => 'App\Policies\SettingPolicy',
        'App\Models\Signature' => 'App\Policies\SignaturePolicy'
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Passport::routes();
    }
}
