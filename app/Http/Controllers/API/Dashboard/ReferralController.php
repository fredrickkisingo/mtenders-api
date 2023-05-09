<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use App\Referral;
use App\Agent;
use Illuminate\Http\Request;

class ReferralController extends Controller
{
    


public function generateCode(Request $request)
{
    $code = $this->generateUniqueCode();

    return response()->json(['code' => $code]);
}

    
private function generateUniqueCode()
    {
        $code = $this->generateNewCode();

        $existingAgent = Agent::where('referral_code', $code)->exists();

        if ($existingAgent) {
            return $this->generateUniqueCode();
        }

        return $code;
    }

    
    private function generateNewCode()
    {
        // Generate a random 6-digit code
        return mt_rand(100000, 999999);
    }

    public function joinUserReferal(Request $request){

        //check if referral code exists
        $request->validate([
            'referral_code' => 'required'
        ]);
        //check if referral code exists in the database

        //if referral code exists, get the user id of the agent
        $referral_code= Referral::where('referral_code', $request->referral_code)->first();


        if($referral_code){
            $agent_id = $referral_code->agent_id;
            $user_id = $referral_code->user_id;
            //check if the user has already been referred
            $user = Referral::where('user_id', $user_id)->first();
            if($user){
                return response()->json([
                    'message' => 'User already referred'
                ]);
            }
            //if user has not been referred, create a new referral
            $referral = Referral::create([
                'user_id' => $user_id,
                'agent_id' => $agent_id,
                'referral_code' => $request->referral_code
            ]);

            return response()->json([
                'message' => 'Referral created successfully'
            ]);
        }

      
    }
}
