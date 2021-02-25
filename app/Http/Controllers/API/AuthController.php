<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DB;
use Illuminate\Support\Str;
use Mail;
use App\Mail\PasswordReset;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users',
            'password' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'active' => 1
        ]);

        return $this->login($request);
    }

    public function login(Request $request)
    {
    	$request->validate([
    		'email' => 'required|email',
    		'password' => 'required'
    	]);

    	$new_request = Request::create('oauth/token', 'POST', [
            'client_id' => env('API_PASSPORT_CLIENT_ID'),
            'client_secret' => env('API_PASSPORT_CLIENT_SECRET'),
            'username' => $request->email,
            'password' => $request->password,
            'grant_type' => 'authorization_code',
            'redirect_uri' => 'https://mtenders.co.ke/callback',
            'scope' => '*',
            'code' => '',
        ]);

        $new_request->headers->set('Origin', '*');

        return app()->handle($new_request);
    }

    public function logout()
    {
        auth()->guard('api')->user()->token()->revoke();

        return 1;
    }

    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);

        $account = User::where('email', $request->email)->first();

        if(is_null($account)) {
            return 0;
        }

        $token = Str::random(20);

        DB::table('password_resets')->insert([
            'email' => $request->email,
            'token' => $token
        ]);

        $this->sendRecoveryEmail($request->email, $token);

        return 1;
    }

    public function sendRecoveryEmail($email, $token)
    {
        Mail::to($email)->send(new PasswordReset($token));
    }

    public function verify(Request $request)
    {
        $request->validate([
            'token' => 'required'
        ]);

        $token = DB::table('password_resets')->where('token', $request->token)->first();

        if(is_null($token)) {
            return 0;
        }

        return 1;
    }

    public function recover(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|confirmed'
        ]);

        $token = DB::table('password_resets')->where('token', $request->token)->first();

        if(is_null($token)) {
            return 0;
        }

        $user = User::where('email', $token->email)->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        $token = DB::table('password_resets')->where('token', $request->token)->delete();

        return 1;
    }
}
