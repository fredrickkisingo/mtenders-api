<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Futurefast\Tradesk\SMS;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'action' => 'required'
        ]);

        switch ($request->action) {
            case 'id_number':
                return $this->updateId($request->id_number);

            case 'phone_number':
                return $this->updatePhone($request);

            case 'otp':
                return $this->validateOTP($request);
            
            default: 
                return 1;
        }
    }

    public function validateOTP($request)
    {
        $request->validate([
            'otp' => 'required'
        ]);

        $user = auth()->guard('api')->user();

        $code_exists = $user->codes()->where([
            'type' => 'phone_number',
            'code' => $request->otp
        ])->first();

        if(is_null($code_exists)) {
            abort(422, 'Invalid Code');
        }

        $code_exists->delete();

        $user->update([
            'phone_number_verified_at' => now()
        ]);

        return 1;
    }

    public function updatePhone($request)
    {
        $request->validate([
            'phone_number' => 'required'
        ]);

        $user = auth()->guard('api')->user();

        $user->update([
            'phone_number' => $request->phone_number
        ]);

        $code = mt_rand(1000, 9999);
        $code_exists = $user->codes()->where('type', 'phone_number')->first();
        $attempts = is_null($code_exists) ? 1 : $code_exists->attempts + 1;

        if($code_exists) {
            $code_exists->update([
                'attempts' => $attempts,
                'code' => $code
            ]);
        } else {
            $user->codes()->create([
                'type' => 'phone_number',
                'code' => $code,
                'attempts' => $attempts
            ]);
        }

        $this->sendSms($code, $request->phone_number);

        return [
            'code' => ''
        ];
    }

    public function sendSms($code, $phone_number)
    {
        $sms = SMS::config([
            'app_key' => '5fd8d260b4118',
            'app_secret' => 'D@t@2018#1234'
        ]);
    
        $sms->to($phone_number)->message("Hello, your OTP is $code")->send();

        return 1;
    }

    public function updateId($id_number)
    {
        $user = auth()->guard('api')->user();

        $user->update([
            'id_number' => $id_number
        ]);

        return $user->getInfo();
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed'
        ]);

        if(Auth::attempt(auth()->user()->email, $request->current_pasword)) {
            auth()->user()->update([
                'password' => $request->new_password
            ]);

            return auth()->user()->parse();
        } else {
            abort(422, 'Incorrect current password');
        }
    }
}
