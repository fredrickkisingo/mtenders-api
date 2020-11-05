<?php

namespace App\Http\Controllers;

use App\Accounting;
use App\Invoice;
use App\InvoiceItem;
use App\MainAccounting;
use Illuminate\Http\Request;
use Log;
use Knox\MPESA\Facades\MPESA;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Payment;
use App\Statement;
use App\User;
use DB;

class MPESAController extends Controller
{

    public function registerURL(){
        dd(MPESA::registerC2bUrl());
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
    
    private function updatePayment($response){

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
