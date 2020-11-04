<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Tender;
use App\Models\Counterparty;
use App\Models\PerformancebondPricing;
use App\Models\Setting;
use App\Models\Performancebond;
use App\Models\BondTemplate;

class PerformancebondsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Performancebond::select('performancebonds.id as bidbond_id', 'performancebonds.unique_id as bidbond_secret', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'performancebonds.template_id as template_id', 'performancebonds.created_at as bidbond_created', 'performancebonds.charge as bidbond_charge', 'tenders.period as tender_period')
            ->join('tenders', 'tenders.id', '=', 'performancebonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->get();
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return [
            'companies' => Company::get(['id', 'name']),
            'counterparties' => Counterparty::get(['id', 'name'])
        ];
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
            'company_id' => 'required',
            'counterparty_id' => 'required|exists:counterparties,id',
            'tender_number' => 'required',
            'tender_purpose' => 'required',
            'addressee' => 'required',
            'amount' => 'required',
            'period' => 'required',
            'start_date' => 'required|date|date_format:Y-m-d',
            'template' => 'required|exists:bond_templates,id'
        ]);

        $data = $request->all();
        $bid_bond_charge = self::calculatePerformancebondCharge($data['amount'], auth()->guard('api')->user()->role_id);

        if (is_null($bid_bond_charge)) {
            return abort(422, 'The selected amount is out of scope. Try another amount.');
        }

        $excise_charge = 0.2 * $bid_bond_charge;

        $indemnity_cost = Setting::where('option', 'indemnity_cost')->first()->value;

        $total_charge = $bid_bond_charge + $excise_charge + $indemnity_cost;

        $tender = Tender::create([
            'number' => $data['tender_number'], 
            'purpose' => $data['tender_purpose'], 
            'addressee' => $data['addressee'], 
            'effective_date' => $data['start_date'], 
            'amount' => $data['amount'], 
            'period' => $data['period'], 
            'company_id' => $data['company_id'], 
            'counterparty_id' => $data['counterparty_id']
        ]);;

        $bid_bond = Performancebond::create([
            'tender_id' => $tender->id,
            'charge' => $bid_bond_charge,
            'template_id' => $data['template'],
            'created_by' => auth()->guard('api')->id(),
            'excise_duty' => $excise_charge,
            'indemnity_cost' => $indemnity_cost,
            'total' => $total_charge
        ]);

        return $bid_bond;
    }

    public static function calculatePerformancebondCharge($amount, $group_id)
    {
        $pricing = PerformancebondPricing::where('user_group_id', '=', $group_id)
            ->where('lower_bound', '<=', $amount)
            ->where('upper_bound', '>=', $amount)
            ->first();

        if ($pricing) {
            return (float) $pricing->cost;
        }

        return null;
    }

    public function templates()
    {
        return BondTemplate::where('type', 'performancebond')->map(function($template) {
            return $template->parse();
        });
    }

    public function getPricing(Request $request)
    {
        $request->validate([
            'amount' => 'required'
        ]);

        $bid_bond_charge = $this->calculatePerformancebondCharge($request->amount, auth()->guard('api')->user()->role_id);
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

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Performancebond $performancebond)
    {
        return view('bond_templates.' . $performancebond->template->unique_id)->with([
            'todays_date'=> now()->format('jS, F Y'),
            'counter_party_name' => $performancebond->tender->counterparty->name,
            'counter_party_postal_address' => $performancebond->tender->counterparty->postal_address,
            'tender_addressee' => $performancebond->tender->addressee,
            'tender_effective_date' => $performancebond->tender->effective_date,
            'tender_expiry_date' => $performancebond->tender->expiry(),
            'tender_number' => $performancebond->tender->unique_id,
            'tender_amount_number' => $performancebond->total,
            'tender_amount_words' => $performancebond->total,
            'tender_purpose' => $performancebond->tender->purpose,
            'company_name' => $performancebond->tender->company->name,
            'company_postal_address' => $performancebond->tender->company->postal_address,
            'bidbond_reference' => $performancebond->unique_id
        ]);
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
