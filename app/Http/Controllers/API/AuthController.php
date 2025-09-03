<?php

namespace App\Http\Controllers\API;

use App\AdminCode;
use App\Agent;
use App\Employee;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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


        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|unique:users',
                'password' => 'required',
                'admin_code' => 'sometimes|string'
            ]);


            //if request validates failed return response with error message
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 401);
            }




            $user = User::create([
                'name' => $request->first_name,
                'last_name' => $request->last_name,
                'surname' => $request->surname,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'active' => 1,
                'is_admin' => false
            ]);

            //check if user has submitted a referral code if so then add an upline in the referral table

            $referral_code = $request->referral_code ?? '';

            if (!empty($referral_code)) {
                $agent_id = Agent::where('referral_code', $referral_code)->first();
                if ($agent_id) {

                    $new_referral = new Referral();
                    $new_referral->user_id = $user->id;
                    $new_referral->referral_code = $referral_code;
                    $new_referral->agent_id = $agent_id->id;
                    $new_referral->save();

                }


                //find the employee with this referral code,if so  then save the referral
                $employee = Employee::where('referral_code', $request->referral_code)->first();
                if ($employee) {
                    $new_employee_referral = new Referral();
                    $new_employee_referral->user_id = $user->id;
                    $new_employee_referral->employee_id = $employee->id;
                    $new_employee_referral->referral_code = $employee->referral_code;
                    $new_employee_referral->is_admin_referral= false;
                    $new_employee_referral->save();
                }

                //find admin with referral cod if so, save details
                $admin_code = AdminCode::where('code', $request->referral_code)->first();
                if ($admin_code) {
                    $new_employee_referral = new Referral();
                    $new_employee_referral->user_id = $user->id;
                    $new_employee_referral->admin_id = $admin_code->user_id;
                    $new_employee_referral->referral_code = $admin_code->code;
                    $new_employee_referral->is_admin_referral= true;
                    $new_employee_referral->save();
                }
            }
            DB::commit();

            return $this->login($request);
        }catch(Exception $e){
            DB::rollBack();
            return response()->json(['error'=>$e->getMessage()],401);


        }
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

            return response()->json([
                'user' => $user,
                'access_token' => $token
            ]);

        }else{

            return response()->json(['error'=>'Invalid credentials.Please try again'],401);

        }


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
