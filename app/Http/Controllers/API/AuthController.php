<?php

namespace App\Http\Controllers\API;

use App\AdminCode;
use App\Agent;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Mail\PasswordReset;
use App\Models\User;
use App\Models\VerificationCode;
use App\Referral;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Register a new user account.
     * - Validates input
     * - Creates the user
     * - Persists referral info if provided
     * - Generates and stores a registration OTP
     * - Logs the user in (existing behavior)
     */
    public function register(Request $request)
    {
        try {
            DB::beginTransaction();

            $validator = Validator::make($request->all(), [
                'first_name' => 'required',
                'last_name'  => 'required',
                'email'      => 'required|unique:users',
                'password'   => 'required',
                'admin_code' => 'sometimes|string'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 401);
            }

            $user = User::create([
                'name'      => $request->first_name,
                'last_name' => $request->last_name,
                'surname'   => $request->surname,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'active'    => 1,
                'is_admin'  => false
            ]);

            // Handle referral code (agent/employee/admin)
            $referral_code = $request->referral_code ?? '';
            if (!empty($referral_code)) {
                // Agent referral
                $agent = Agent::where('referral_code', $referral_code)->first();
                if ($agent) {
                    $new_referral = new Referral();
                    $new_referral->user_id = $user->id;
                    $new_referral->referral_code = $referral_code;
                    $new_referral->agent_id = $agent->id;
                    $new_referral->save();
                }

                // Employee referral
                $employee = Employee::where('referral_code', $request->referral_code)->first();
                if ($employee) {
                    $new_employee_referral = new Referral();
                    $new_employee_referral->user_id = $user->id;
                    $new_employee_referral->employee_id = $employee->id;
                    $new_employee_referral->referral_code = $employee->referral_code;
                    $new_employee_referral->is_admin_referral = false;
                    $new_employee_referral->save();
                }

                // Admin referral
                $admin_code = AdminCode::where('code', $request->referral_code)->first();
                if ($admin_code) {
                    $new_employee_referral = new Referral();
                    $new_employee_referral->user_id = $user->id;
                    $new_employee_referral->admin_id = $admin_code->user_id;
                    $new_employee_referral->referral_code = $admin_code->code;
                    $new_employee_referral->is_admin_referral = true;
                    $new_employee_referral->save();
                }
            }

            // Create a registration OTP for the user
          $code =  $this->createOtp($user, 'registration');
                
                // Send OTP via email
                $details = [
                    'user_name' => $request->first_name,
                    'email' => $request->email,
                    'code' => $code
                ];
                
                $user->notify(new \App\Notifications\SendEmailOtp($details, $user->email));
            DB::commit();

            // Preserve original behavior: auto-login after register
            //here now return notification for user to verify otp
            return response()->json([
                'message' => 'Registration successful. Please verify your account with the OTP sent.',
                'requires_otp' => true,
                'email' => $user->email
            ]);
            // return $this->login($request);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 401);
        }
    }

    /**
     * Login user with email/password and generate OTP.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'verify_otp' => 'sometimes|boolean' // Optional flag to verify OTP
        ]);

        if (auth()->attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = auth()->user();

          
                // Generate and send OTP
                $code = $this->createOtp($user, 'login');
                
                // Send OTP via email
                $details = [
                    'user_name' => $user->name,
                    'email' => $user->email,
                    'code' => $code
                ];
                $user->notify(new \App\Notifications\SendEmailOtp($details, $user->email));

                return response()->json([
                    'message' => 'OTP sent to your email',
                    'requires_otp' => true,
                    'email' => $user->email
                ]);
        
        }

        return response()->json(['error' => 'Invalid credentials. Please try again'], 401);
    }

    /**
     * Revoke the current access token.
     */
    public function logout()
    {
        auth()->guard('api')->user()->token()->revoke();

        return 1;
    }

    /**
     * Initiate password reset and email the token.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);

        $account = User::where('email', $request->email)->first();

        if (is_null($account)) {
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

    /**
     * Send recovery email for password reset.
     */
    public function sendRecoveryEmail($email, $token)
    {
        Mail::to($email)->send(new PasswordReset($token));
    }

    /**
     * Verify a password reset token (not OTP).
     */
    public function verify(Request $request)
    {
        $request->validate([
            'token' => 'required'
        ]);

        $token = DB::table('password_resets')->where('token', $request->token)->first();

        if (is_null($token)) {
            return 0;
        }

        return 1;
    }

    /**
     * Complete password recovery by updating the user's password.
     */
    public function recover(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'password' => 'required|confirmed'
        ]);

        $token = DB::table('password_resets')->where('token', $request->token)->first();

        if (is_null($token)) {
            return 0;
        }

        $user = User::where('email', $token->email)->firstOrFail();

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        DB::table('password_resets')->where('token', $request->token)->delete();

        return 1;
    }

    /**
     * Generate and store an OTP for a given user and type.
     * - Removes existing OTPs for the user/type
     * - Creates a new 6-digit code
     */
    protected function createOtp(User $user, string $type = 'registration'): string
    {
        VerificationCode::where('user_id', $user->id)
            ->where('type', $type)
            ->delete();

        $code = (string) random_int(100000, 999999);

        VerificationCode::create([
            'user_id'  => $user->id,
            'type'     => $type,
            'code'     => $code,
            'attempts' => 0,
        ]);

        return $code;
    }



    /**
     * Verify  OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $otp = VerificationCode::where('user_id', $user->id)
            ->where('code', $request->otp)
            ->first();

        if (!$otp) {
            return response()->json(['error' => 'Invalid OTP'], 401);
        }

        // Delete the used OTP
        $otp->delete();
        // Generate access token and return user data
        $token = $user->createToken('access_token')->accessToken;
        return response()->json([
            'user' => $user,
            'access_token' => $token
        ]);
    }

    /**
     * Resend OTP to user's email.
     * Supports both 'registration' and 'login' OTP types.
     * 
     * Expected payload: { "email": "user@example.com", "type": "registration" }
     * Returns: Success message with email confirmation
     */
    public function resendOtp(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'type' => 'required|in:registration,login'
            ]);

            $user = User::where('email', $request->email)->first();
            
            if (is_null($user)) {
                return response()->json([
                    'error' => 'User not found with the provided email address.'
                ], 404);
            }

            $code = $this->createOtp($user, $request->type);

            // Prepare details for email notification
            $details = [
                'user_name' => $user->name ?? $user->first_name ?? 'User',
                'email' => $user->email,
                'code' => $code
            ];

            // Send OTP via email
            $user->notify(new \App\Notifications\SendEmailOtp($details, $user->email));

            return response()->json([
                'message' => 'OTP has been resent to your email address.',
                'email' => $user->email,
                'type' => $request->type
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'Failed to resend OTP. Please try again later.',
                'details' => $e->getMessage()
            ], 500);
        }
    }
}
