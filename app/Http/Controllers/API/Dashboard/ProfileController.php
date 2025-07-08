<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Jobs\SMSAlert;
use App\Models\User;
use GuzzleHttp\Client;
use App\Notifications\SendEmailOtp;
use Exception;
use stdClass;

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
        \Log::info("update id");
        $user = auth()->guard('api')->user();


        //here call on the iprs api to check if the id number is valid
        //if it is valid then proceed to save the id number
        //if it is not valid then return a message to the user that the id number is not valid
        $url = config("app.IPRS_URL") . "/databyid?number=" . $id_number;
        $client = new Client();

        try {
  
            $res = $client->get($url, [
              'auth' => [
                config('app.IPRS_KEY'),
                config('app.IPRS_SECRET')
              ]
            ]);
      
             $response = json_decode($res->getBody()->getContents(), true);
      


            if ($response['valid']) {
                $first_name= $response['first_name'];
                $last_name= $response['other_name'];
                $surname = $response['surname'];
                $id_number = $response['id_number'];
                //send a response to tell user if is valid or not then check the first name and last name against the names submitted 
                //if they match then proceed to save the user details
                //if they dont match then return a message to the user that the names dont match
                // "name":"Fredrick","last_name":"Kisingo","surname":"Gakuo",
                if ((strtolower($first_name) == strtolower($user->name) && strtolower($surname) == strtolower($user->surname)) || (strtolower($first_name) == strtolower($user->name) && strtolower($last_name) == strtolower($user->last_name))) {
                    $user->update([
                        'id_number' => $id_number
                    ]);
            
                    return $user->getInfo();
                }else{

                    return response()->json(['error' => 'Your details do not match. Please use the correct ID number']);



                }
                


            } else {
                
                return response()->json(['error' => 'Incorrect details.Please try again']);


            }
          } catch (Exception $e) {

            $response = new stdClass();
            $response->valid = false;
            \Log::error($e->getMessage());
            return response()->json(['error' => 'Your details do not match please use the correct id number']);

          } catch (\Exception $e) {
            $response = new stdClass();
            $response->valid = false;
            \Log::error($e->getMessage());
            return response()->json(['error' => 'Your details do not match please use the correct id number']);

        }

      
    }

    public function iprs(Request $request){

    }

    public function individualresults(Request $request)

    {
        
        $client = new Client();

        $url = config("app.IPRS_URL") . "/databyid?number=" . $request->keyword;
                
        try {
  
            $res = $client->get($url, [
              'auth' => [
                config('app.IPRS_KEY'),
                config('app.IPRS_SECRET')
              ]
            ]);
      
             $response = json_decode($res->getBody()->getContents(), true);
      
             \Log::info($response);
            if ($response['valid']) {

                //send a response to tell user if is valid or not then check the first name and last name against the names submitted 
                //if they match then proceed to save the user details
                //if they dont match then return a message to the user that the names dont match
                
                

            } else {
                return response()->json('Search Failed');
            }
          } catch (ClientException $e) {
            $response = new stdClass();
            $response->valid = false;
            Log::error($e->getMessage());
          } catch (\Exception $e) {
            $response = new stdClass();
            $response->valid = false;
            Log::error($e->getMessage());
      
        }
    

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
