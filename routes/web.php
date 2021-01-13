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

Route::post('/mobile/c2b/confirmation/callback', 'MPESAController@c2bConfirmation');

Route::post('/mobile/trx-status/confirmation/callback', 'MPESAController@trxStatusConfirmation');

Route::get('register-urls', 'MPESAController@registerURL');


Route::get('/mail', function() {
    dispatch(new \App\Jobs\SMSAlert('0714995379', "Your bidbond request has been received. We will notify you once it is ready for download."));
});