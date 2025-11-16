<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;

//route to do artisan call optimize clear
Route::get('/clear', function() {
    Artisan::call('optimize:clear');
    return "Cleared!";
});

Route::group(['prefix' => 'v1', 'namespace' => 'API','as' => 'api.v1.'], function() {

    Route::post('stk_callback', 'MPESAController@stkCallback');
    Route::post('iprs-check', 'MPESAController@iprschceck');


    Route::post('register', 'AuthController@register')->middleware('guest');

    Route::post('login', 'AuthController@login')->middleware('guest');

    Route::post('logout', 'AuthController@logout')->middleware('auth:api');

    Route::post('reset-password', 'AuthController@reset')->middleware('guest');

    Route::post('verify-account', 'AuthController@verify')->middleware('guest');
    Route::post('verify-otp', 'AuthController@verifyOtp')->middleware('guest');
    Route::post('resend-otp', 'AuthController@resendOtp')->middleware('guest');
    Route::post('recover-account', 'AuthController@recover')->middleware('guest');


    Route::get('init', 'InitController@init');

    Route::get('quote/create', 'QuotesController@create');
    Route::post('quote', 'QuotesController@store');

    Route::get('dashboard/companies/resolution', 'Dashboard\CompaniesController@resolution');
    Route::get('bank-companies', 'Dashboard\BanksController@getBanksAndCompanies');

    Route::get('dashboard/signatures/{sig}/file', 'Dashboard\SignaturesController@serveFile')
        ->name('dashboard.signatures.file.signed')->middleware('signed');
    Route::get('dashboard/bidbonds/{id}/download-pdf', 'Dashboard\BidbondsController@downloadBidbondPdf')->withoutMiddleware('auth:api');


    Route::group(['middleware' => 'auth:api', 'prefix' => 'dashboard', 'namespace' => 'Dashboard','as' => 'dashboard.'], function() {

        Route::get('home', 'HomeController@stats');

        Route::post('profile', 'ProfileController@update');


        Route::get('/agents/generate-code', 'ReferralController@generateCode');
        Route::get('/generate-admin-unique-code', 'UsersController@generateAdminUniqueCode');



        Route::post('activate-user', 'UsersController@activateUser');
        Route::post('suspend-user', 'UsersController@suspendUser');
        Route::post('refer-user', 'ReferralController@joinUserReferal');


        Route::resource('counterparties', 'CounterpartiesController');

        Route::resource('bidbond-pricing', 'BidbondPricingController');

        Route::resource('bond-templates', 'BondTemplatesController');

        Route::resource('performancebond-pricing', 'PerformancebondPricingController');

        Route::resource('roles', 'RolesController');
        Route::get('/users/pending-approval', 'UsersController@pendingApproval');
        Route::get('/users/pending-approval/{id}', 'UsersController@pendingApprovalShow');

        Route::resource('users', 'UsersController');

        // User approval routes
        Route::post('users/{id}/approve', 'UsersController@approve');
        Route::post('users/{id}/reject', 'UsersController@reject');

        // Employee referrals routes
        Route::get('employee-referrals', 'EmployeeReferralsController@index');
        Route::get('employee-referrals/count', 'EmployeeReferralsController@count');
        Route::get('employee-referrals/{id}', 'EmployeeReferralsController@show');

        // Admin referrals management routes
        Route::get('admin/referrals', 'AdminReferralsController@index');
        Route::get('admin/referrals/count', 'AdminReferralsController@count');
        Route::get('admin/employees/{id}', 'AdminReferralsController@getEmployeeDetails');
        Route::get('admin/employees/{id}/referrals', 'AdminReferralsController@getEmployeeReferrals');
        Route::get('admin/employees/{id}/referral-tree', 'AdminReferralsController@getReferralTree');

        // Referral metrics routes for visualization
        Route::get('admin/metrics/referrals-over-time', 'ReferralMetricsController@getReferralsOverTime');
        Route::get('admin/metrics/referrals-by-source', 'ReferralMetricsController@getReferralsBySource');
        Route::get('admin/metrics/top-referrers', 'ReferralMetricsController@getTopReferrers');
        Route::get('admin/metrics/growth-rate', 'ReferralMetricsController@getReferralGrowthRate');
        Route::get('admin/metrics/conversion', 'ReferralMetricsController@getReferralConversionMetrics');
        Route::get('admin/metrics/dashboard-summary', 'ReferralMetricsController@getDashboardSummary');

        Route::resource('companies', 'CompaniesController');
        Route::resource('banks', 'BanksController');

        Route::resource('signatures', 'SignaturesController');

        Route::resource('insurance', 'InsuranceCompaniesController');

        Route::resource('company-directors', 'CompanyDirectorsController');
        Route::resource('company-attachments', 'CompanyAttachmentsController');

        Route::resource('quotes', 'QuotesController');

        Route::post('bidbonds/get-payment', 'BidbondsController@getPaymentInfo');
        Route::post('bidbonds/confirm-payment', 'BidbondsController@confirmPayment');
        Route::post('bidbonds/getpricing', 'BidbondsController@getPricing');
        Route::post('bidbonds/templates', 'BidbondsController@templates');
        Route::get('bidbonds/{id}/view', 'BidbondsController@view');
        Route::get('bidbonds/{id}/document', 'BidbondsController@getDocument');
        Route::post('bidbonds/{id}/document', 'BidbondsController@uploadDocument');
        Route::post('bidbonds/{id}/decline', 'BidbondsController@decline');
        Route::resource('bidbonds', 'BidbondsController');

        Route::post('performancebonds/get-payment', 'PerformancebondsController@getPaymentInfo');
        Route::post('performancebonds/makepayment', 'PerformancebondsController@initiatePayment');
        Route::post('bidbonds/makepayment', 'BidbondsController@initiatePayment');

        Route::post('performancebonds/confirm-payment', 'PerformancebondsController@confirmPayment');
        Route::post('performancebonds/getpricing', 'PerformancebondsController@getPricing');
        Route::post('performancebonds/templates', 'PerformancebondsController@templates');
        Route::get('performancebonds/{id}/view', 'PerformancebondsController@view');
        Route::get('performancebonds/{id}/document', 'PerformancebondsController@getDocument');
        Route::post('performancebonds/{id}/document', 'PerformancebondsController@uploadDocument');
        Route::resource('performancebonds', 'PerformancebondsController');
        Route::get('settings', 'SettingsController@show');
        Route::post('settings', 'SettingsController@update');

        Route::post('update-password', 'ProfileController@updatePassword');
    });
});
