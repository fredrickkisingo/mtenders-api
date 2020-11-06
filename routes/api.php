<?php

Route::group(['prefix' => 'v1', 'namespace' => 'API'], function() {
    Route::post('register', 'AuthController@register')->middleware('guest');
    Route::post('login', 'AuthController@login')->middleware('guest');
    Route::post('logout', 'AuthController@logout')->middleware('auth:api');
    Route::post('reset-password', 'AuthController@reset')->middleware('guest');
    Route::post('verify-account', 'AuthController@verify')->middleware('guest');
    Route::post('recover-account', 'AuthController@recover')->middleware('guest');

    Route::get('init', 'InitController@init');

    Route::get('quote/create', 'QuotesController@create');
    Route::post('quote', 'QuotesController@store');

    Route::get('dashboard/companies/resolution', 'Dashboard\CompaniesController@resolution');

    Route::group(['middleware' => 'auth:api', 'prefix' => 'dashboard', 'namespace' => 'Dashboard'], function() {
        Route::get('home', 'HomeController@stats');

        Route::post('profile', 'ProfileController@update');

        Route::resource('counterparties', 'CounterpartiesController');

        Route::resource('bidbond-pricing', 'BidbondPricingController');

        Route::resource('bond-templates', 'BondTemplatesController');

        Route::resource('performancebond-pricing', 'PerformancebondPricingController');

        Route::resource('roles', 'RolesController');

        Route::resource('users', 'UsersController');

        Route::resource('companies', 'CompaniesController');
        Route::resource('company-directors', 'CompanyDirectorsController');

        Route::resource('quotes', 'QuotesController');

        Route::post('bidbonds/getpricing', 'BidbondsController@getPricing');
        Route::post('bidbonds/templates', 'BidbondsController@templates');
        Route::resource('bidbonds', 'BidbondsController');

        Route::post('performancebonds/getpricing', 'PerformancebondsController@getPricing');
        Route::post('performancebonds/templates', 'PerformancebondsController@templates');
        Route::resource('performancebonds', 'PerformancebondsController');
    });
});