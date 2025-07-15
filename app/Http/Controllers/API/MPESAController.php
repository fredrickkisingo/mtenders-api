<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Knox\MPESA\Facades\MPESA;
use App\Models\Performancebond;
use App\Models\Bidbond;
use Carbon\Carbon;
use App\Payment;
use GuzzleHttp\Client;

class MPESAController extends Controller
{

    public function registerURL(){
        $mpesa = MPESA::registerC2bUrl();
    }


    public function c2bConfirmation(Request $request)
    {
        $response = json_decode($request->getContent(), true);

        Log::info('C2B Confirmation: ' . request()->ip());
        Log::info($response);

        $mpesa_transaction_id = $response['TransID'];

        if (!$mpesa_transaction_id) {

            $message = ["ResultCode" => 0, "ResultDesc" => "Success"];
            Log::info($message);

        }

        $this->updatePayment($response);

        $message = ["ResultCode" => 0, "ResultDesc" => "Success"];

        Log::info($message);
    }

    public function trxStatusConfirmation(Request $request)
    {
        $message = ["ResultCode" => 0, "ResultDesc" => "Nice Status"];

        Log::info($message);
    }

    public function stkCallback(Request $request){

        $response = json_decode($request->getContent(), true);


        $merchant_request_id = $response['Body']['stkCallback']['MerchantRequestID'];

        if($response['Body']['stkCallback']['ResultCode'] == 0){

            //update the status to success

            Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'paid']);

            // Check if either performance bond or bid bond exists with the unique id and update only the one that exists
            $unique_id = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];
            // Convert unique_id to string to avoid numeric comparison issues
            $unique_id_str = (string)$unique_id;

            // Check if performance bond exists
            if(Performancebond::where('unique_id', $unique_id_str)->exists()) {
                Performancebond::where('unique_id', $unique_id_str)->update(['paid'=> true]);
            }
            // Check if bid bond exists
            else if(Bidbond::where('unique_id', $unique_id_str)->exists()) {
                Bidbond::where('unique_id', $unique_id_str)->update(['paid'=> true]);
            }
            $mpesa_transaction_id = $response['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'];
            $merchant_transaction_id = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];
            $date_time = Carbon::parse($response['Body']['stkCallback']['CallbackMetadata']['Item'][3]['Value']);
            $amount = $response['Body']['stkCallback']['CallbackMetadata']['Item'][0]['Value'];
            $phone = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];
            $payer = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];

            $exists = Payment::where('transaction_id', $merchant_request_id)->count();

            $existing_payment = Payment::where('transaction_id', $merchant_request_id)->first();


            if ($exists == 0) {
                $payment = Payment::create([
                    'transaction_id' => $mpesa_transaction_id,
                    'date_time' => $date_time,
                    'amount' => $amount,
                    'phone' => $phone,
                    'payer' => $payer,
                    'status'=>'paid'
                ]);
            }else{
                //here now update the status accordingly to the stk callback

                if($response['Body']['stkCallback']['ResultCode'] == 0){

                    //update the status to success

                    Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'paid']);

                    // Check if either performance bond or bid bond exists with the unique id and update only the one that exists
                    // Convert unique_id to string to avoid numeric comparison issues
                    $unique_id_str = (string)$existing_payment->account;

                    // Check if performance bond exists
                    if(Performancebond::where('unique_id', $unique_id_str)->exists()) {
                        Performancebond::where('unique_id', $unique_id_str)->update(['paid'=> true]);
                    }
                    // Check if bid bond exists
                    else if(Bidbond::where('unique_id', $unique_id_str)->exists()) {
                        Bidbond::where('unique_id', $unique_id_str)->update(['paid'=> true]);
                    }
                }elseif($response['Body']['stkCallback']['ResultCode'] == 1032){

                    //update the status to cancelled
                    Payment::where('transaction_id',$mpesa_transaction_id)->update(['status'=>'cancelled']);

                }

            }

        }elseif($response['Body']['stkCallback']['ResultCode'] == 1032){

            //update the status to cancelled
            Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'cancelled']);

        }elseif($response['Body']['stkCallback']['ResultCode'] == 1037){

            //update the status to cancelled
            Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'timed_out']);
        }elseif($response['Body']['stkCallback']['ResultCode'] == 2001){

            Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'initiator_issue']);

        }

    }
    private function updatePayment($response)
    {
        $mpesa_transaction_id = $response['TransID'];
        $date_time = Carbon::parse($response['TransTime']);
        $amount = $response['TransAmount'];
        $account = strtoupper(preg_replace('/\s+/', '', $response['BillRefNumber']));
        $merchant_transaction_id = $response['ThirdPartyTransID'];
        $phone = $response['MSISDN'];
        $payer = preg_replace('!\s+!', ' ', ucwords(strtolower($response['FirstName'] . ' ' . $response['MiddleName'] . ' ' . $response['LastName'])));

        $exists = Payment::where('transaction_id', $mpesa_transaction_id)->count();

        if ($exists == 0) {
            $payment = Payment::create([
                'transaction_id' => $mpesa_transaction_id,
                'date_time' => $date_time,
                'amount' => $amount,
                'account' => $account,
                'phone' => $phone,
                'payer' => $payer,
            ]);
        }
    }

    public function iprschceck(Request $request){


        $url = "http://197.248.4.134/iprs/databyid?number=" . $request->id_number;
        $client = new Client();

        try {

            $res = $client->get($url, [
                'auth' => [
                    'nic',
                    'q9xZ#GKK'
                ]
            ]);

            $response = json_decode($res->getBody()->getContents(), true);

            \Log::info($response);
            if ($response['valid']) {



            } else {
                return response()->json('Search Failed');
            }
        } catch ( \Exception $e) {

            \Log::error($e->getMessage());


            return response()->json($e->getMessage());

        } catch (\Exception $e) {

            return response()->json($e->getMessage());

            Log::error($e->getMessage());

        }
    }
}
