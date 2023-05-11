<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SMSAlert;
use App\Models\User;
use App\Notifications\SendEmailOtp;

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

        $user = Auth::guard('api')->user();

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

        $details = [
            'user_name' => $user->name,
            'email'=>$user->email,
            'code'=>$code
        ];


        //send an email for user to receive the otp
        
        
        $user= User::where('email',$user->email)->first();
        // $user->notify(new SendEmailOtp($details, $user->email));

        //commented out send sms as for now as we fix the sms issue
        $this->sendSms($code, $request->phone_number);

        return [
            'code' => ''
        ];
    }

    public function sendSms($code, $phone_number)
    {
        dispatch(new SMSAlert($phone_number, "Hello, your OTP is $code"));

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
