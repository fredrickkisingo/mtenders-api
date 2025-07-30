<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use App\Referral;
use App\Employee;
use App\Agent;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReferralMetricsController extends Controller
{
    /**
     * Get referrals over time (daily, weekly, monthly)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralsOverTime(Request $request)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Get parameters
        $period = $request->input('period', 'monthly');
        $startDate = $request->input('start_date', Carbon::now()->subYear()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // Format for grouping based on period
        $dateFormat = $period === 'daily' ? 'Y-m-d' : ($period === 'weekly' ? 'Y-W' : 'Y-m');
        $periodLabel = $period === 'daily' ? 'day' : ($period === 'weekly' ? 'week' : 'month');

        // Query to get referrals over time
        $referralsOverTime = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '{$dateFormat}') as period"),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        // Format data for chart
        $labels = [];
        $data = [];

        foreach ($referralsOverTime as $item) {
            $labels[] = $item->period;
            $data[] = $item->count;
        }

        return response()->json([
            'chart_data' => [
                'type' => 'line',
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Referrals per ' . $periodLabel,
                        'data' => $data,
                        'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                        'borderColor' => 'rgba(75, 192, 192, 1)',
                        'borderWidth' => 1
                    ]
                ]
            ],
            'total_referrals' => array_sum($data),
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Get referrals by source (employee, agent, admin)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralsBySource(Request $request)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Get parameters
        $startDate = $request->input('start_date', Carbon::now()->subYear()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // Query to get referrals by source
        $referralsByEmployee = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('employee_id')
            ->count();

        $referralsByAgent = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('agent_id')
            ->count();

        $referralsByAdmin = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_admin_referral', true)
            ->count();

        // Format data for chart
        $labels = ['Employees', 'Agents', 'Admins'];
        $data = [$referralsByEmployee, $referralsByAgent, $referralsByAdmin];

        return response()->json([
            'chart_data' => [
                'type' => 'pie',
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Referrals by Source',
                        'data' => $data,
                        'backgroundColor' => [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)'
                        ],
                        'borderColor' => [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)'
                        ],
                        'borderWidth' => 1
                    ]
                ]
            ],
            'total_referrals' => array_sum($data),
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Get top referrers (employees, agents, admins)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getTopReferrers(Request $request): JsonResponse
    {
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $limit = $request->input('limit', 10);
        $startDate = $request->input('start_date', Carbon::now()->subYear()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        $topEmployees = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('employee_id')
            ->select('employee_id', DB::raw('COUNT(*) as count'))
            ->groupBy('employee_id')
            ->orderBy('count', 'desc')
            ->limit($limit)
            ->get();

        $employeeData = [];
        foreach ($topEmployees as $item) {
            $employee = Employee::find($item->employee_id);
            if ($employee) {
                $employeeData[] = [
                    'id' => $employee->id,
                    'name' => $employee->name,
                    'email' => $employee->email,
                    'referral_count' => $item->count
                ];
            }
        }

        $topAgents = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('agent_id')
            ->select('agent_id', DB::raw('COUNT(*) as count'))
            ->groupBy('agent_id')
            ->orderBy('count', 'desc')
            ->limit($limit)
            ->get();

        $agentData = [];
        foreach ($topAgents as $item) {
            $agent = Agent::find($item->agent_id);
            if ($agent) {
                $agentData[] = [
                    'id' => $agent->id,
                    'name' => $agent->name ?? 'Unknown',
                    'email' => $agent->email ?? 'Unknown',
                    'referral_count' => $item->count
                ];
            }
        }

        $topAdmins = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->where('is_admin_referral', true)
            ->whereNotNull('admin_id')
            ->select('admin_id', DB::raw('COUNT(*) as count'))
            ->groupBy('admin_id')
            ->orderBy('count', 'desc')
            ->limit($limit)
            ->get();

        $adminData = [];
        foreach ($topAdmins as $item) {
            $admin = User::find($item->admin_id);
            if ($admin) {
                $adminData[] = [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'referral_count' => $item->count
                ];
            }
        }

        $allReferrers = array_merge($employeeData, $agentData, $adminData);
        usort($allReferrers, function($a, $b) {
            return $b['referral_count'] - $a['referral_count'];
        });
        $allReferrers = array_slice($allReferrers, 0, $limit);

        $labels = array_map(function($item) {
            return $item['name'];
        }, $allReferrers);

        $data = array_map(function($item) {
            return $item['referral_count'];
        }, $allReferrers);

        return response()->json([
            'chart_data' => [
                'type' => 'bar',
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Top Referrers',
                        'data' => $data,
                        'backgroundColor' => 'rgba(153, 102, 255, 0.2)',
                        'borderColor' => 'rgba(153, 102, 255, 1)',
                        'borderWidth' => 1
                    ]
                ]
            ],
            'top_employees' => $employeeData,
            'top_agents' => $agentData,
            'top_admins' => $adminData,
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Get referral growth rate
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralGrowthRate(Request $request)
    {
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $period = $request->input('period', 'monthly'); // weekly, monthly
        $months = $request->input('months', 12);

        $startDate = Carbon::now()->subMonths($months)->startOfMonth();
        $endDate = Carbon::now();

        $dateFormat = $period === 'weekly' ? 'Y-W' : 'Y-m';
        $periodLabel = $period === 'weekly' ? 'week' : 'month';

        $referralsOverTime = Referral::whereBetween('created_at', [$startDate, $endDate])
            ->select(
                DB::raw("DATE_FORMAT(created_at, '{$dateFormat}') as period"),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $labels = [];
        $counts = [];
        $growthRates = [];
        $previousCount = null;

        foreach ($referralsOverTime as $item) {
            $labels[] = $item->period;
            $counts[] = $item->count;

            if ($previousCount !== null && $previousCount > 0) {
                $growthRate = (($item->count - $previousCount) / $previousCount) * 100;
                $growthRates[] = round($growthRate, 2);
            } else {
                $growthRates[] = 0;
            }

            $previousCount = $item->count;
        }

        return response()->json([
            'chart_data' => [
                'type' => 'line',
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Referral Count',
                        'data' => $counts,
                        'backgroundColor' => 'rgba(75, 192, 192, 0.2)',
                        'borderColor' => 'rgba(75, 192, 192, 1)',
                        'borderWidth' => 1,
                        'yAxisID' => 'y'
                    ],
                    [
                        'label' => 'Growth Rate (%)',
                        'data' => $growthRates,
                        'backgroundColor' => 'rgba(255, 99, 132, 0.2)',
                        'borderColor' => 'rgba(255, 99, 132, 1)',
                        'borderWidth' => 1,
                        'yAxisID' => 'y1'
                    ]
                ]
            ],
            'period' => $period,
            'months' => $months,
            'average_growth_rate' => count($growthRates) > 0 ? round(array_sum($growthRates) / count($growthRates), 2) : 0
        ]);
    }

    /**
     * Get referral conversion metrics
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getReferralConversionMetrics(Request $request)
    {
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        $startDate = $request->input('start_date', Carbon::now()->subYear()->toDateString());
        $endDate = $request->input('end_date', Carbon::now()->toDateString());

        // This is a placeholder for conversion metrics
        // In a real implementation, you would need to define what "conversion" means in your system
        // For example, it could be users who signed up through a referral and then completed a specific action

        // For this example, let's assume we're tracking:
        // 1. Total referrals
        // 2. Users who registered through referrals
        // 3. Users who completed a profile
        // 4. Users who made a transaction

        $totalReferrals = Referral::whereBetween('created_at', [$startDate, $endDate])->count();

        // These would be replaced with actual queries based on your data model
        $registeredUsers = $totalReferrals; // Assuming all referrals lead to registration
        $completedProfiles = (int)($registeredUsers * 0.75); // Placeholder: 75% of registered users complete profiles
        $madeTransactions = (int)($registeredUsers * 0.40); // Placeholder: 40% of registered users make transactions

        // Calculate conversion rates
        $registrationRate = $totalReferrals > 0 ? ($registeredUsers / $totalReferrals) * 100 : 0;
        $profileCompletionRate = $registeredUsers > 0 ? ($completedProfiles / $registeredUsers) * 100 : 0;
        $transactionRate = $registeredUsers > 0 ? ($madeTransactions / $registeredUsers) * 100 : 0;

        // Format data for funnel chart
        $labels = ['Referrals', 'Registrations', 'Completed Profiles', 'Made Transactions'];
        $data = [$totalReferrals, $registeredUsers, $completedProfiles, $madeTransactions];

        return response()->json([
            'chart_data' => [
                'type' => 'funnel',
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Conversion Funnel',
                        'data' => $data,
                        'backgroundColor' => [
                            'rgba(255, 99, 132, 0.2)',
                            'rgba(54, 162, 235, 0.2)',
                            'rgba(255, 206, 86, 0.2)',
                            'rgba(75, 192, 192, 0.2)'
                        ],
                        'borderColor' => [
                            'rgba(255, 99, 132, 1)',
                            'rgba(54, 162, 235, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(75, 192, 192, 1)'
                        ],
                        'borderWidth' => 1
                    ]
                ]
            ],
            'conversion_rates' => [
                'registration_rate' => round($registrationRate, 2),
                'profile_completion_rate' => round($profileCompletionRate, 2),
                'transaction_rate' => round($transactionRate, 2)
            ],
            'start_date' => $startDate,
            'end_date' => $endDate
        ]);
    }

    /**
     * Get referral dashboard summary
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function getDashboardSummary(Request $request)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Get time periods for comparison
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $thisWeekStart = Carbon::now()->startOfWeek();
        $lastWeekStart = Carbon::now()->subWeek()->startOfWeek();
        $lastWeekEnd = Carbon::now()->subWeek()->endOfWeek();
        $thisMonthStart = Carbon::now()->startOfMonth();
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Get counts for different time periods
        $todayCount = Referral::whereDate('created_at', $today)->count();
        $yesterdayCount = Referral::whereDate('created_at', $yesterday)->count();
        $thisWeekCount = Referral::whereBetween('created_at', [$thisWeekStart, Carbon::now()])->count();
        $lastWeekCount = Referral::whereBetween('created_at', [$lastWeekStart, $lastWeekEnd])->count();
        $thisMonthCount = Referral::whereBetween('created_at', [$thisMonthStart, Carbon::now()])->count();
        $lastMonthCount = Referral::whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])->count();
        $totalCount = Referral::count();

        // Calculate percentage changes
        $dailyChange = $yesterdayCount > 0 ? (($todayCount - $yesterdayCount) / $yesterdayCount) * 100 : 0;
        $weeklyChange = $lastWeekCount > 0 ? (($thisWeekCount - $lastWeekCount) / $lastWeekCount) * 100 : 0;
        $monthlyChange = $lastMonthCount > 0 ? (($thisMonthCount - $lastMonthCount) / $lastMonthCount) * 100 : 0;

        // Get source distribution
        $byEmployee = Referral::whereNotNull('employee_id')->count();
        $byAgent = Referral::whereNotNull('agent_id')->count();
        $byAdmin = Referral::where('is_admin_referral', true)->count();

        return response()->json([
            'summary' => [
                'today' => [
                    'count' => $todayCount,
                    'change' => round($dailyChange, 2),
                    'comparison' => 'yesterday'
                ],
                'this_week' => [
                    'count' => $thisWeekCount,
                    'change' => round($weeklyChange, 2),
                    'comparison' => 'last week'
                ],
                'this_month' => [
                    'count' => $thisMonthCount,
                    'change' => round($monthlyChange, 2),
                    'comparison' => 'last month'
                ],
                'total' => $totalCount
            ],
            'source_distribution' => [
                'by_employee' => [
                    'count' => $byEmployee,
                    'percentage' => $totalCount > 0 ? round(($byEmployee / $totalCount) * 100, 2) : 0
                ],
                'by_agent' => [
                    'count' => $byAgent,
                    'percentage' => $totalCount > 0 ? round(($byAgent / $totalCount) * 100, 2) : 0
                ],
                'by_admin' => [
                    'count' => $byAdmin,
                    'percentage' => $totalCount > 0 ? round(($byAdmin / $totalCount) * 100, 2) : 0
                ]
            ]
        ]);
    }
}
