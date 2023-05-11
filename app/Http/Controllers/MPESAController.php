<?php

namespace App\Http\Controllers;

use App\Models\Bidbond;
use Illuminate\Http\Request;
use Log;
use Knox\MPESA\Facades\MPESA;
use App\Models\Performancebond;
use Carbon\Carbon;
use App\Payment;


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

        Log::info('STK Callback: ' . request()->ip());
        Log::info($response);

        $merchant_request_id = $response['Body']['stkCallback']['MerchantRequestID'];
        $mpesa_transaction_id = $response['Body']['stkCallback']['CallbackMetadata']['Item'][1]['Value'];
        $merchant_transaction_id = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];
        $date_time = Carbon::parse($response['Body']['stkCallback']['CallbackMetadata']['Item'][3]['Value']);
        $amount = $response['Body']['stkCallback']['CallbackMetadata']['Item'][0]['Value'];
        $phone = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];
        $payer = $response['Body']['stkCallback']['CallbackMetadata']['Item'][4]['Value'];

        $exists = Payment::where('transaction_id', $merchant_request_id)->count();

        $existing_payment = Payment::where('transaction_id', $merchant_request_id)->first();

        \Log::info($existing_payment);
        
        if ($exists == 0) {
            $payment = Payment::create([
                'transaction_id' => $merchant_request_id,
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


                //check whether it is a bidbond or performance bond

                $bid_bond_exists = Bidbond::where('unique_id',$existing_payment->account);
                $performance_bond_exists = Performancebond::where('unique_id',$existing_payment->account);

                if($bid_bond_exists->count() > 0  && $amount >= $bid_bond_exists->first()->charge){
                    $bid_bond_exists->update(['paid'=>true,'status'=>'paid']);
                }elseif($performance_bond_exists->count() > 0  && $amount >= $performance_bond_exists->first()->charge){
                    $performance_bond_exists->update(['paid'=>true,'status'=>'paid']);

                }
            }elseif($response['Body']['stkCallback']['ResultCode'] == 1032){

                //update the status to cancelled
                Payment::where('transaction_id',$merchant_request_id)->update(['status'=>'cancelled']);

            }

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
}
