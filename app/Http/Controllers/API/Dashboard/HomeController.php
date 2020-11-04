<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bidbond;
use App\Models\Performancebond;
use App\Models\Quote;
use App\Models\Company;

class HomeController extends Controller
{
    public function stats()
    {
        return [
            'stats' => [
                'bidbonds' => Bidbond::count(),
                'performancebonds' => Performancebond::count(),
                'quotes' => Quote::count(),
                'companies' => Company::count()
            ],
            'quotes_chart' => $this->quotesChart(),
            'bonds_chart' => $this->bondsChart()
        ];
    }

    public function bondsChart()
    {
        $bidbonds = Bidbond::whereDate('created_at', '>=', now()->subDays(7))
            ->get()->map(function($bidbond) {
                $bidbond->group_by = $bidbond->created_at->format('Y-m-d');

                return $bidbond;
            })->groupBy('group_by')
            ->map(function($group, $date) {
                return [
                    'key' => $date,
                    'value' => $group->count()
                ];
            })->values();

        $performancebonds = Performancebond::whereDate('created_at', '>=', now()->subDays(7))
            ->get()->map(function($bidbond) {
                $bidbond->group_by = $bidbond->created_at->format('Y-m-d');

                return $bidbond;
            })->groupBy('group_by')
            ->map(function($group, $date) {
                return [
                    'key' => $date,
                    'value' => $group->count()
                ];
            })->values();

        return [
            'labels' => $this->normalizeDates($bidbonds, 7)->pluck('key'),
            'datasets' => [
                [
                    'label' => 'Number of bidbonds generated',
                    'data' => $this->normalizeDates($bidbonds, 7)->pluck('value')
                ],
                [
                    'label' => 'Number of performacebonds generated',
                    'data' => $this->normalizeDates($performancebonds, 7)->pluck('value')
                ]
            ]
        ];
    }

    protected function normalizeDates($data, $range=30)
    {
        $normalized = collect([]);
        $now = now()->subDays($range);

        while ($now <= now()) {
            if($data->pluck('key')->contains($now->format('Y-m-d'))) {
                $normalized->push($data->where('key', $now->format('Y-m-d'))->first());
            } else {
                $normalized->push([
                    'key' => $now->format('Y-m-d'),
                    'value' => 0
                ]);
            }

            $now->addDays(1);
        }

        return $normalized;
    }

    public function quotesChart()
    {
        $data = Quote::whereDate('created_at', '>=', now()->subDays(30))
            ->get()->map(function($quote) {
                $quote->group_by = $quote->created_at->format('Y-m-d');

                return $quote;
            })->groupBy('group_by')
            ->map(function($group, $date) {
                return [
                    'key' => $date,
                    'value' => $group->count()
                ];
            })->values();

        return [
            'labels' => $this->normalizeDates($data)->pluck('key'),
            'datasets' => [
                [
                    'label' => 'Number of quotes generated',
                    'data' => $this->normalizeDates($data)->pluck('value')
                ]
            ]
        ];
    }
}
