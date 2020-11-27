<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BidbondPricing;

class BidbondPricingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', BidbondPricing::class);

        return BidbondPricing::get()->map(function($price) {
            return $price->parse();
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
        $this->authorize('create', BidbondPricing::class);

        $request->validate([
            'user_group_id' => 'required',
			'lower_bound' => 'required',
			'upper_bound' => 'required',
			'cost' => 'required',
			'charge_type' => 'required',
			'discount' => 'required'
        ]);

        $data = $request->all();

		return BidbondPricing::create($data);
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
        $pricing = BidbondPricing::findOrFail($id);
        $this->authorize('update', $pricing);

        $request->validate([
            'user_group_id' => 'required',
			'lower_bound' => 'required',
			'upper_bound' => 'required',
			'cost' => 'required',
			'charge_type' => 'required',
			'discount' => 'required'
        ]);

        $pricing->update($request->all());

		return 1;
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(BidbondPricing $bidbond_pricing)
    {
        $this->authorize('delete', $bidbond_pricing);
        
        $bidbond_pricing->delete();

        return 1;
    }
}
