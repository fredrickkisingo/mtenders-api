<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * The common part of the MPesa API endpoints
     * @var string $base_url
     */
    private $base_url;
    /**
     * The consumer key
     * @var string $consumer_key
     */
    public $consumer_key;
    /**
     * The consumer key secret
     * @var string $consumer_secret
     */
    public $consumer_secret;
    /**
     * The MPesa Paybill number
     * @var int $paybill
     */
    public $paybill;
    /**
     * The Lipa Na MPesa paybill number
     * @var int $lipa_na_mpesa
     */
    public $lipa_na_mpesa;
    /**
     * The Lipa Na MPesa paybill number SAG Key
     * @var string $lipa_na_mpesa_key
     */
    public $lipa_na_mpesa_key;
    /**
     * The Mpesa portal Username
     * @var string $initiator_username
     */
    public $initiator_username;
    /**
     * The Mpesa portal Password
     * @var string $initiator_password
     */
    public $initiator_password;
    /**
     * The Callback common part of the URL eg "https://domain.com/callbacks/"
     * @var string $initiator_password
     */
    private $callback_baseurl;
    /**
     * The test phone number provided by safaricom.
     * @var string $test_msisdn
     */
    private $test_msisdn;
    /**
     * The signed API credentials
     * @var string $cred
     */
    private $cred;
    private $access_token;
    private $stk_access_token;

    /*Callbacks*/
    public $bctimeout;
    public $bcresult;
    public $bbtimeout;
    public $bbresult;
    public $baltimeout;
    public $balresult;
    public $statustimeout;
    public $statusresult;
    public $reversetimeout;
    public $reverseresult;
    public $cbvalidate;
    public $cbconfirm;
    public $lnmocallback;
    public $b2cconsumer_key;
    public $b2cconsumer_secret;
    public $b2cpaybill;
    public $b2cshortcode;
    public $b2cinitiator_username;

    /**
     * Construct method
     *
     * Initializes the class with an array of API values.
     *
     * @param array $config
     * @return void
     * @throws exception if the values array is not valid
     */



    public function __construct()
    {
        if (config('mpesa.mpesa_env')=='sandbox') {
            $this->base_url = 'https://sandbox.safaricom.co.ke';
        } else {
            $this->base_url = 'https://api.safaricom.co.ke';
        }
        //Base URL for the API endpoints. This is basically the 'common' part of the API endpoints
         $this->consumer_key = config('mpesa.consumer_key'); 	//App Key. Get it at https://developer.safaricom.co.ke
         $this->consumer_secret = config('mpesa.consumer_secret'); 					//App Secret Key. Get it at https://developer.safaricom.co.ke
         $this->b2cconsumer_key = config('mpesa.b2cconsumer_key'); 	//App Key. Get it at https://developer.safaricom.co.ke
         $this->b2cconsumer_secret = config('mpesa.b2cconsumer_secret'); 					//App Secret Key. Get it at https://developer.safaricom.co.ke


        $this->bcresult= config('mpesa.b2c_result');
        $this->b2cshortcode= config('mpesa.b2cshortcode');

         $this->paybill = config('mpesa.paybill'); 									//The paybill/till/lipa na mpesa number
         $this->b2cpaybill = config('mpesa.b2cpaybill'); 									//The paybill/till/lipa na mpesa number
         $this->lipa_na_mpesa = config('mpesa.short_code');								//Lipa Na Mpesa online checkout shortcode
         $this->lipa_na_mpesa_key = config('mpesa.passkey');	//Lipa Na Mpesa online checkout password
         $this->initiator_username = config('mpesa.b2cinitiator_username'); 					//Initiator Username.
         $this->initiator_password = config('mpesa.initiator_password'); 				//Initiator password.

         $this->callback_baseurl = 'https://hot-husky-0.loca.lt/api/callback';
        $this->lnmocallback = config('mpesa.stk_callback_url');
        $this->test_msisdn = config('mpesa.test_msisdn');
        // c2b the urls
        $this->cbvalidate=config('mpesa.c2b_validate_callback');
        $this->cbconfirm=config('mpesa.c2b_confirm_callback');

        // b2c URLs
        $this->bctimeout=config('mpesa.b2c_timeout');
        $this->bcresult=config('mpesa.b2c_result');

         $this->access_token = $this->getAccessToken(); //Set up access token
         $this->stk_access_token= $this->getStkAccessToken($this->consumer_key,$this->consumer_secret);
    $this->b2cconsumer_secret = config('mpesa.b2cconsumer_secret'); 					//App Secret Key. Get it at https://developer.safaricom.co.ke);
    }
 /**
     * Submit Request
     *
     * Handles submission of all API endpoints queries
     *
     * @param string $url The API endpoint URL
     * @param json $data The data to POST to the endpoint $url
     * @return object|boolean Curl response or FALSE on failure
     * @throws exception if the Access Token is not valid
     */

    public function setCred($b2c_initiator_password)
    {
        if (config('mpesa.mpesa_env')=='sandbox') {
            $pubkey=File::get(__DIR__.'/cert/sandbox.cer');
        } else {
            $pubkey=File::get(__DIR__.'/cert/production.cer');
        }
        openssl_public_encrypt($b2c_initiator_password, $output, $pubkey, OPENSSL_PKCS1_PADDING);
        $this->cred = base64_encode($output);
        return $this->cred;
    }


    public function getAccessToken()
    {
        $credentials = base64_encode($this->consumer_key.':'.$this->consumer_secret);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->base_url.'/oauth/v1/generate?grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials, 'Content-Type: application/json'));
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);
        curl_close($ch);

        $response = json_decode($response);

        if ($info["http_code"] == 200) {
            $access_token = $response->access_token;
            $this->access_token = $access_token;
            return $access_token;
        } else {
            //throw new Exception("Invalid Consumer key or secret");
            return false;
        }

    }

    public function getStkAccessToken($consumer_key,$consumer_secret)
    {
        $credentials = base64_encode($consumer_key.':'.$consumer_secret);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->base_url.'/oauth/v1/generate?grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials, 'Content-Type: application/json'));
        // Disable SSL verification for development
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $response = curl_exec($ch);
        $info = curl_getinfo($ch);

        curl_close($ch);
        $response = json_decode($response);


        if ($info["http_code"] == 200) {
            $stk_access_token = $response->access_token;
            $this->stk_access_token = $stk_access_token;


            return $stk_access_token;
        } else {
            //throw new Exception("Invalid Consumer key or secret");
            return false;
        }

    }
    public function getB2CAccessToken($b2c_consumerkey,$b2c_consumersecret)
        {
            $credentials = base64_encode($b2c_consumerkey.':'.$b2c_consumersecret);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->base_url.'/oauth/v1/generate?grant_type=client_credentials');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Basic '.$credentials, 'Content-Type: application/json'));
            $response = curl_exec($ch);
            $info = curl_getinfo($ch);
            curl_close($ch);
            $response = json_decode($response);

            if ($info["http_code"] == 200) {
                $access_token = $response->access_token;
                $this->access_token = $access_token;
                return $access_token;


            } else {
                //throw new Exception("Invalid Consumer key or secret");

                return false;
            }
        }
    private function submit_request($url, $data)
    { // Returns cURL response

        if (isset($this->access_token)) {
            $access_token = $this->access_token;
        } else {
            $access_token = $this->getAccessToken();
        }


        if ($access_token != '' && $access_token !== false) {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer '.$access_token));

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            $response = curl_exec($curl);
            curl_close($curl);
            return $response;
        } else {
            return false;
        }
    }
    private function submit_stkrequest($url, $data,$stkconsumerkey,$stkconsumersecret)
    { // Returns cURL response



            $access_token = $this->getStkAccessToken($stkconsumerkey,$stkconsumersecret);


        if ($access_token !== '' && $access_token !== false) {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer '.$access_token));

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);
            // Disable SSL verification for development
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);

            $response = curl_exec($curl);
            $info = curl_getinfo($curl);
            curl_close($curl);
            return $response;
        } else {
            \Log::error("Failed to get STK access token");
            return false;
        }
    }


    private function submitb2c_request($url, $data,$b2c_consumerkey,$b2c_consumersecret)
    {// Returns cURL response
        $access_token = $this->getB2CAccessToken($b2c_consumerkey,$b2c_consumersecret);

        if ($access_token != '' && $access_token !== false) {
            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json','Authorization: Bearer '.$access_token));

            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_POST, true);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $data);

            $response = curl_exec($curl);
            curl_close($curl);
            return $response;
        } else {
            return false;
        }
    }


    /**
     * Transaction Reversal
     *
     * This method is used to reverse a transaction
     *
     * @param int $receiver Phone number in the format 2547xxxxxxxx
     * @param string $trx_id Transaction ID of the Transaction you want to reverse eg LH7819VXPE
     * @param int $amount The amount from the transaction to reverse
     * @return object Curl Response from submit_request, FALSE on failure
     */



    public function initiateReversal($receiver, $trx_id, $amount){

        $data = array(
            'CommandID' => 'TransactionReversal',
            'ReceiverParty' => $this->test_msisdn,
            'RecieverIdentifierType' => 1, //1=MSISDN, 2=Till_Number, 4=Shortcode
            'Remarks' => 'Testing',
            'Amount' => $amount,
            'Initiator' => $this->initiator_username,
            'SecurityCredential' => $this->cred,
            'QueueTimeOutURL' => $this->reversetimeout,
            'ResultURL' => $this->reverseresult,
            'TransactionID' => 'LIE81C8EFI'
        );
        $data = json_encode($data);
        $url = $this->base_url.'/mpesa/reversal/v1/request';
        $response = $this->submit_request($url, $data);
        return $response;

    }
    public function b2c($amount, $phone,$transaction_fee,$b2c_shortcode,$b2c_initiator_password,$b2c_consumer_key,$b2c_initiator_name,$b2c_consumer_secret)
    {
        //this function will set b2c credentials
        //deducting 16 bob
        $amount=$amount- $transaction_fee;

        if (substr($phone, 0, 2) == "07" || substr($phone, 0, 1) == "01") {
            $phone = "254" . substr($phone, 1);
        } else {
            $phone = $phone;
        }

        $security_credential = $this->setCred($b2c_initiator_password);

        $request_data = array(

            'InitiatorName' => $b2c_initiator_name,
            'SecurityCredential' => $security_credential,
            'CommandID' => 'BusinessPayment',
            'Amount' => $amount,
            'PartyA' => $b2c_shortcode,
            'PartyB' => $phone,
            'Remarks' => 'Ecobba Payments',
            'QueueTimeOutURL' => $this->bctimeout,
            'ResultURL' => $this->bcresult,
            'Occasion' => 'Customer Payments' //Optional
        );


        // dd($request_data);
        $data = json_encode($request_data);
        $url = $this->base_url.'/mpesa/b2c/v1/paymentrequest';
        $response = $this->submitb2c_request($url, $data,$b2c_consumer_key,$b2c_consumer_secret);

        return $response;
    }


       /**
     * Client to Business
     *
     * This method is used to register URLs for callbacks when money is sent from the MPesa toolkit menu
     *
     * @param string $confirmURL The local URL that MPesa calls to confirm a payment
     * @param string $ValidationURL The local URL that MPesa calls to validate a payment
     * @return object Curl Response from submit_request, FALSE on failure
     */

    public function c2bRegisterUrls()
    {
        $request_data = array(
            'ShortCode' => $this->lipa_na_mpesa,
            'ResponseType' => 'Completed',
            'ConfirmationURL' => '',
            'ValidationURL' => ''
        );
        $data = json_encode($request_data);
        //header('Content-Type: application/json');

        $url = $this->base_url.'/mpesa/c2b/v2/registerurl';
        $response = $this->submit_request($url, $data);

        return $response;
    }

   /*********************************************************************
     *
     * 	LNMO APIs
     *
     * *******************************************************************/

     public function initiateStk($amount, $phone_number){

        $stkshortcode= $this->lipa_na_mpesa;
        $stkpasskey= $this->lipa_na_mpesa_key;
        $stkconsumerkey= $this->consumer_key;
        $stkconsumersecret= $this->consumer_secret;
        $ref= "BondPayment";
        $desc= "BondPayment";



        try{
            if (!is_numeric($amount) || $amount < 1 || !is_numeric($phone_number)) {
                throw new \Exception("Invalid phone number.Please try again");
            }
            $timestamp = date('YmdHis');
            $passwd = base64_encode($stkshortcode.$stkpasskey.$timestamp);
            $data = array(
                'BusinessShortCode' => $stkshortcode,
                'Password' => $passwd,
                'Timestamp' => $timestamp,
                'TransactionType' => 'CustomerPayBillOnline',
                'Amount' => $amount,
                'PartyA' => $phone_number,
                'PartyB' => $stkshortcode,
                'PhoneNumber' => $phone_number,
                'CallBackURL' =>  $this->lnmocallback,
                'AccountReference' => $ref,
                'TransactionDesc' => $desc,
            );
            $data = json_encode($data);

            $url = $this->base_url.'/mpesa/stkpush/v1/processrequest';
            $response = $this->submit_stkrequest($url, $data,$stkconsumerkey,$stkconsumersecret);

            \Log::info($response);
            if (isset($response)) {

                return json_encode( $data = [
                    'result' => [
                        'success' => true,
                        'message' => "",
                        'response'=>$response
                    ],
               ]);

            } else {
                return json_encode( $data = [
                    'result' => [
                        'success' => false,
                        'message' => "",
                        'response'=>''
                    ],
               ]);
            }


            }catch( \Exception $e){
                return json_encode( $data = [
                    'result' => [
                        'success' => false,
                        'message' => $e->getMessage(),
                        'response'=>''
                    ],
               ]);
            }
     }

     public function initiateB2C($amount, $phone, $remarks,$b2c_initiator_password)
     {

         //this function will set b2c credentials
         $this->setCred($b2c_initiator_password);
         $request_data = array(
             'InitiatorName' => $this->initiator_username,
             'SecurityCredential' => $this->cred,
             'CommandID' => 'BusinessPayment',
             'Amount' => $amount,
             'PartyA' => $this->b2cpaybill,
             'PartyB' => $phone,
             'Remarks' => $remarks,
             'QueueTimeOutURL' => $this->bctimeout,
             'ResultURL' => $this->bcresult,
             'Occasion' => '' //Optional
         );
         $data = json_encode($request_data);
         $url = $this->base_url.'/mpesa/b2c/v1/paymentrequest';
         $response = $this->submit_request($url, $data);

         return $response;
     }
}
