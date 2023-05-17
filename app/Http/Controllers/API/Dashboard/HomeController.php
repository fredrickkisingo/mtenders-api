<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Agent;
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
        $auth = auth()->guard('api');

        \Log::info(auth()->user());
        if(auth()->user()->is_admin) {
            return $this->adminStats();
        }

        return $this->guestStats();
    }

    public function guestStats()
    {

        // $auth = auth()->guard('api');

                if(auth()->user()->role_id !== 0){
                    if(auth()->user()->role->name == 'Agent'||auth()->user()->role->name == 'Agent' ){
                        return [
                            'stats' => [
                                'bidbonds' => Bidbond::where('created_by', auth()->id())->count(),
                                'performancebonds' => Performancebond::where('created_by', auth()->id())->count(),
                                'companies' => Company::where('user_id', auth()->id())->count(),
                            ],
                            
                            'bidbonds' => $this->userBidbonds(),
                            'referal_code'=>Agent::where('user_id',auth()->id())->first()->referral_code,
                            'performancebonds' => $this->userPerformancebonds()
                        ];
                    }
                }
     
        return [
            'stats' => [
                'bidbonds' => Bidbond::where('created_by', auth()->id())->count(),
                'performancebonds' => Performancebond::where('created_by', auth()->id())->count(),
                'companies' => Company::where('user_id', auth()->id())->count(),
            ],
            'bidbonds' => $this->userBidbonds(),
            'performancebonds' => $this->userPerformancebonds()
        ];
    }

    public function userBidbonds()
    {
        return Bidbond::filter()->select('bidbonds.id as bidbond_id', 'bidbonds.unique_id as bidbond_secret', 'bidbonds.status as bidbond_status', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'bidbonds.template_id as template_id', 'bidbonds.created_at as bidbond_created', 'bidbonds.charge as bidbond_charge', 'tenders.period as tender_period')
            ->join('tenders', 'tenders.id', '=', 'bidbonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->orderByDesc('bidbonds.created_at')
            ->limit(10)
            ->get();
    }

    public function userPerformancebonds()
    {
        return Performancebond::filter()->select('performancebonds.id as performancebond_id', 'performancebonds.status as performancebond_status','performancebonds.unique_id as performancebond_secret', 'tenders.addressee as tender_addressee', 'tenders.effective_date as tender_effective_date', 'tenders.period as tender_period', 'tenders.number as tender_number', 'tenders.amount as tender_amount', 'tenders.purpose as tender_purpose', 'counterparties.name as counterparty_name', 'companies.name as company_name', 'counterparties.postal_address as counter_party_postal_address', 'tenders.company_id as company_id', 'performancebonds.template_id as template_id', 'performancebonds.created_at as performancebond_created', 'performancebonds.charge as performancebond_charge', 'tenders.period as tender_period')
            ->join('tenders', 'tenders.id', '=', 'performancebonds.tender_id')
            ->join('counterparties', 'counterparties.id', '=', 'tenders.counterparty_id')
            ->join('companies', 'companies.id', '=', 'tenders.company_id')
            ->orderByDesc('performancebonds.created_at')
            ->limit(10)
            ->get();
    }

    public function adminStats()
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
