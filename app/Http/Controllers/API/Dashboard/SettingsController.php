<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function show()
    {
        $this->authorize('view', Setting::first());

        $indemnity = Setting::firstOrCreate([
            'option' => 'indemnity_cost'
        ]);

        return [
            'indemnity_cost' => $indemnity->value ? $indemnity->value : 0
        ];
    }

    public function update(Request $request)
    {
        $this->authorize('update', Setting::first());

        $request->validate([
            'indemnity_cost' => 'required'
        ]);

        $indemnity = Setting::firstOrCreate([
            'option' => 'indemnity_cost'
        ])->update([
            'value' => $request->indemnity_cost
        ]);

        return 1;
    }
}
