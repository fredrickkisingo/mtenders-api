<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PerformancebondPricing;

class PerformancebondPricingController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', PerformancebondPricing::class);

        return PerformancebondPricing::get()->map(function($price) {
            return $price->parse();
        });
    }
    
    public function store(Request $request)
    {
        $this->authorize('create', PerformancebondPricing::class);

        $request->validate([
            'user_group_id' => 'required',
			'lower_bound' => 'required',
			'upper_bound' => 'required',
			'cost' => 'required',
			'charge_type' => 'required',
            'timeline'=>'required'
        ]);


        $data = $request->all();
        $data['discount'] = 0;

		return PerformancebondPricing::create($data);
    }

    public function update(Request $request, $id)
    {
        $pricing = PerformancebondPricing::findOrFail($id);
        $this->authorize('update', $pricing);

        $request->validate([                                                                                                                                              
            'user_group_id' => 'required',
			'lower_bound' => 'required',
			'upper_bound' => 'required',
			'cost' => 'required',
			'charge_type' => 'required',
            'timeline'=>'required'
        ]);

        $pricing->update($request->all());

		return 1;
    }

    public function destroy(PerformancebondPricing $performancebond_pricing)
    {
        $this->authorize('delete', $performancebond_pricing);

        $performancebond_pricing->delete();

        return 1;
    }
}
