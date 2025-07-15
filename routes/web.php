<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return 'waiting';
});

Route::get('/web-waiting', function () {
    return 'web waiting!';
});


Route::post('/mobile/c2b/confirmation/callback', 'MPESAController@c2bConfirmation');

Route::post('/mobile/trx-status/confirmation/callback', 'MPESAController@trxStatusConfirmation');

Route::get('register-urls', 'MPESAController@registerURL');


Route::get('/mail', function() {
    $quote = App\Models\Quote::find(22);

    return new App\Mail\Quote($quote);
});

// Bidbond verification route
Route::get('/verify-bidbond/{unique_id}', 'BidbondVerificationController@verify');
