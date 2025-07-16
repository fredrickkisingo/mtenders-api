<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\BidbondPricing;
use App\Models\PerformancebondPricing;
use App\Models\Quote;
use App\Models\Counterparty;
use App\Mail\Quote as MailQuote;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SMSAlert;
use App\Traits\CalculatesPrice;

class QuotesController extends Controller
{
    use CalculatesPrice;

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
        $pricing = $this->getPerformancebondPricing($request->amount, 2, $request->tenure);

        $data = $request->all();
        $data['charge'] = ceil($pricing['total']);
        $data['type'] = 'performancebond';
        $data['counterparty_id'] = $request->counterparty;
        $data['performancebond_charge'] = $pricing['performancebond_charge'];
        $data['cash_cover'] = $pricing['cash_cover'];
        $data['phone_number'] = $request->phone_number;
        $data['email']=$request->email;
        $data['bank_id'] = isset($request->bank_id) ? $request->bank_id : null;
        $data['insurance_company_id'] = isset($request->insurance_id) ? $request->insurance_id : null;
        $quote = Quote::create($data);

        $dat['total'] = ceil($pricing['total']);
        $dat['performancebond_charge'] = (int)ceil($pricing['performancebond_charge']);
        $dat['status'] = ceil($pricing['performancebond_charge']) > 1;
        $dat['cash_cover'] = ceil($pricing['cash_cover']);

        if($dat['status']) {
            $this->sendQuote($quote);
        }

        return $dat;
    }

    private function bidbond($request)
    {

        $pricing = $this->getBidbondPricing($request->amount, 2,null);

        $data = $request->all();
        $data['charge'] = ceil($pricing['total']);
        $data['type'] = 'bidbond';
        $data['email']=$request->email;
        $data['counterparty_id'] = $request->counterparty;
        $data['bank_id'] = isset($request->bank_id) ? $request->bank_id : null;
        $data['insurance_company_id'] = isset($request->insurance_id) ? $request->insurance_id : null;
        $quote = Quote::create($data);

        $dat['total'] = ceil($pricing['total']);
        $dat['bid_bond_charge'] = (int)ceil($pricing['bid_bond_charge']);
        $dat['status'] = ceil($pricing['bid_bond_charge']) >= 1;

        if($dat['status']) {
            $this->sendQuote($quote);
        }

        return $dat;
    }

    private function sendQuote($quote)
    {

        Mail::to($quote->email)->send(new MailQuote($quote));

        dispatch(new SMSAlert($quote->phone_number, "Your quote for KES $quote->amount is KES $quote->charge"));

        return 'email_sent';
    }

    private function calculatePerformancePrice($data)
    {

        $performancebond_charge = $this->getPerformancePricing($data);

        $pricing = [
            'performancebond_charge' => $performancebond_charge,
            'total' => $performancebond_charge
        ];

        return $pricing;
    }

    private function calculatePrice($data)
    {
        $bid_bond_charge = $this->getPricing($data);

        $pricing = [
            'bid_bond_charge' => $bid_bond_charge,
            'total' => $bid_bond_charge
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
