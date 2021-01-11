<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\BidbondPricing;
use App\Models\PerformancebondPricing;
use App\Models\Quote;
use App\Models\Setting;
use App\Models\Counterparty;
use App\Mail\BidbondQuote;
use Mail;
use Futurefast\Tradesk\SMS;

class QuotesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return Counterparty::get(['id', 'name']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'amount' => 'required|numeric|min:50,000|max:5000000',
            'tenure' => 'required|in:30,60,90,120,150,180,210,365',
            'counterparty' => 'required',
            'type' => 'required',
            'phone_number' => 'required'
        ]);

        if($request->type == 'bidbond') {
            return $this->bidbond($request);
        } elseif($request->type == 'performancebond') {
            return $this->performance($request);
        }
    }

    private function performance($request)
    {
        $bond_amount = $request->amount;
   
        $data = ['amount' => $bond_amount];

        $role = Role::where('name', '=', 'customer')->first();

        $data['group_id'] = is_null($role) ? 2 : $role->id;

        $pricing = $this->calculatePerformancePrice($data);

        $data = $request->all();
        $data['charge'] = ceil($pricing['total']);
        $data['type'] = 'bidbond';
        $data['counterparty_id'] = $request->counterparty;
        $data['phone_number'] = $request->phone_number;
        $quote = Quote::create($data);

        $dat['total'] = ceil($pricing['total']);
        $dat['excise_duty'] = $pricing['excise_duty'];
        $dat['performancebond_charge'] = (int)ceil($pricing['performancebond_charge']);
        $dat['indemnity_cost'] = $pricing['indemnity_cost'];
        $dat['status'] = ceil($pricing['performancebond_charge']) > 1;

        if($dat['status']) {
            $this->sendQuote($quote);
        }

        return $dat;
    }

    private function bidbond($request)
    {
        $bond_amount = $request->amount;
   
        $data = ['amount' => $bond_amount];

        $role = Role::where('name', '=', 'customer')->first();

        $data['group_id'] = is_null($role) ? 2 : $role->id;

        $pricing = $this->calculatePrice($data);

        $data = $request->all();
        $data['charge'] = ceil($pricing['total']);
        $data['type'] = 'performance';
        $data['counterparty_id'] = $request->counterparty;
        $data['phone_number'] = $request->phone_number;
        $quote = Quote::create($data);

        $dat['total'] = ceil($pricing['total']);
        $dat['excise_duty'] = $pricing['excise_duty'];
        $dat['bid_bond_charge'] = (int)ceil($pricing['bid_bond_charge']);
        $dat['indemnity_cost'] = $pricing['indemnity_cost'];
        $dat['status'] = ceil($pricing['bid_bond_charge']) > 1;

        if($dat['status']) {
            $this->sendQuote($quote);
        }

        return $dat;
    }

    private function sendQuote($quote)
    {
        Mail::to($quote->email)->send(new BidbondQuote($quote));

        $sms = SMS::config([
            'app_key' => '5fd8d260b4118',
            'app_secret' => 'D@t@2018#1234'
        ]);
    
        $sms->to($quote->phone_number)->message("Your quote for KES $quote->amount is KES $quote->charge")->send();

        return 'email_sent';
    }

    private function calculatePerformancePrice($data)
    {
        $performancebond_charge = $this->getPerformancePricing($data);
        $excise_charge = 0.2 * $performancebond_charge;
        $indemnity_cost = Setting::where('option', 'indemnity_cost')->first()->value;

        $pricing = [
            'performancebond_charge' => $performancebond_charge,
            'excise_duty' => $excise_charge,
            'indemnity_cost' => $indemnity_cost,
            'total' => $performancebond_charge + $excise_charge + $indemnity_cost
        ];

        return $pricing;
    }

    private function calculatePrice($data)
    {
        $bid_bond_charge = $this->getPricing($data);
        $excise_charge = 0.2 * $bid_bond_charge;
        $indemnity_cost = Setting::where('option', 'indemnity_cost')->first()->value;

        $pricing = [
            'bid_bond_charge' => $bid_bond_charge,
            'excise_duty' => $excise_charge,
            'indemnity_cost' => $indemnity_cost,
            'total' => $bid_bond_charge + $excise_charge + $indemnity_cost
        ];

        return $pricing;
    }

    private function getPricing($data)
    {
        $pricing = BidBondPricing::where('user_group_id', '=', $data['group_id'])
            ->where('lower_bound', '<=', $data['amount'])
            ->where('upper_bound', '>=', $data['amount'])
            ->first();
            
        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                return (float) $pricing->cost;
            }
            
            return (float) round($pricing->cost * $data['amount'] / 100); 
        }

        return null;
    }

    private function getPerformancePricing($data)
    {
        $pricing = PerformancebondPricing::where('user_group_id', '=', $data['group_id'])
            ->where('lower_bound', '<=', $data['amount'])
            ->where('upper_bound', '>=', $data['amount'])
            ->first();

        if ($pricing) {
            if ($pricing->charge_type == 'fixed') {
                return (float) $pricing->cost;
            }
            
            return (float) round($pricing->cost * $data['amount'] / 100); 
            }

        return null;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
