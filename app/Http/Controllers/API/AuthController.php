<?php

namespace App\Http\Controllers\API;

use App\Agent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use DB;
use Illuminate\Support\Str;
use Mail;
use App\Mail\PasswordReset;
use App\Referral;
use Illuminite\Support\Facades\Auth;
use  Illuminate\Support\Facades\Validator;
class AuthController extends Controller
{
    public function register(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name'=>'required',
            'email' => 'required|unique:users',
            'password' => 'required'
        ]);



        //if request validate failed return response with error message
        if ($validator->fails()) {
            \Log::info($validator->errors());
            return response()->json(['error'=>$validator->errors()]);
        }



        $user = User::create([
            'name' => $request->first_name,
            'last_name'=>$request->last_name,
            'surname'=>$request->surname,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'active' => 1
        ]);

        //check if user has submitted a refferal code if so then add an upline in the referrals table

        $referral_code= isset($request->referralcode)?$request->referral_code:'';

        if(!empty($refferal_code)){
            $agent_id = Agent::where('referral_code',$referral_code)->first();
            if($agent_id){

                $new_referral = new Referral();
                $new_referral->user_id = $user->id;
                $new_referral->referral_code = $referral_code;
                $new_referral->agent_id = $agent_id->id;
                $new_referral->save();

            }
        }
        return $this->login($request);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'

        ]);

        if(auth()->attempt((['email' => $request->email, 'password' => $request->password]))) {

            //set user as authenticated
            // $user = auth()->user();


            // auth()->guard('api')->user();

            $user = auth()->user();

            $token = $user->createToken('access_token')->accessToken;

            \Log::info($token);
            return response()->json([
                'user' => $user,
                'access_token' => $token
            ]);
        }


        // dd(config('app.API_PASSPORT_CLIENT_ID'));

        // $new_request = Request::create('oauth/token', 'POST', [
        //     'client_id' => config('app.API_PASSPORT_CLIENT_ID'),
        //     'client_secret' => config('app.API_PASSPORT_CLIENT_SECRET'),
        //     'username' => $request->email,
        //     'password' => $request->password,
        //     'grant_type' => 'password',
        //     'scope' => '*'
        // ]);

        // $new_request->headers->set('Origin', '*');

        // return app()->handle($new_request);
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
