<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\BidbondPricing;
use App\Models\Quote;
use App\Models\Setting;

class QuotesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', Quote::class);

        return Quote::filter()->get()->map(function($quote) {
            return $quote->parse();
        });
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', Quote::class);

        $request->validate([
            'email' => 'required|email',
            'amount' => 'required|numeric|min:50,000|max:5000000',
            'tenure' => 'required|in:30,60,90,120,150,180,210,365',
            'counterparty' => 'required'
        ]);

        $bond_amount = $request->amount;
   
        $data = ['amount' => $bond_amount];

        $role = Role::where('name', '=', 'customer')->first();

        $data['group_id'] = is_null($role) ? 2 : $role->id;

        $pricing = $this->calculatePrice($data);

        $data = $request->all();
        $data['charge'] = ceil($pricing['total']);
        $data['type'] = 'bidbond';
        $data['counterparty_id'] = $request->counterparty;
        $quote = Quote::create($data);

        $dat['total'] = ceil($pricing['total']);
        $dat['excise_duty'] = $pricing['excise_duty'];
        $dat['bid_bond_charge'] = (int)ceil($pricing['bid_bond_charge']);
        $dat['indemnity_cost'] = $pricing['indemnity_cost'];

        return $this->sendQuote($request);
    }

    private function sendQuote($request)
    {
        // TODO: send quote to email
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
            return $pricing->cost;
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
