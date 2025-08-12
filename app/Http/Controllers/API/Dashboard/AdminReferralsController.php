<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use App\Referral;
use App\Employee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;

class AdminReferralsController extends Controller
{
    /**
     * Display a listing of all referrals with search and pagination.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        // Check if user is admin or has permission to view admin referrals
        $user = auth()->user();
        if (!$user->is_admin && !$user->permissions()->contains('admin_referrals.view')) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required or missing permission: admin_referrals.view'
            ], 403);
        }

        // Get query parameters for search and pagination
        $perPage = $request->input('per_page', 10);
        $page = $request->input('page', 1);
        $referrerSearch = $request->input('referrer', '');
        $referredSearch = $request->input('referred', '');

        // Start building the query
        $query = Referral::query()
            ->select(
                'referrals.id',
                'referrals.created_at',
                'referrals.user_id',
                'referrals.employee_id',
                DB::raw("TRIM(CONCAT_WS(' ', users.name, users.surname, users.last_name)) AS user_name"),
                'users.email as user_email',
                'users.phone_number as user_phone_number',
                'employees.name as employee_name'
            )
            ->join('users', 'referrals.user_id', '=', 'users.id')
            ->leftJoin('employees', 'referrals.employee_id', '=', 'employees.id');

        // Apply search filters if provided
        if (!empty($referrerSearch)) {
            $query->where(function ($q) use ($referrerSearch) {
                $q->where('employees.name', 'like', "%{$referrerSearch}%")
                  ->orWhere('employees.email', 'like', "%{$referrerSearch}%");
            });
        }

        if (!empty($referredSearch)) {
            $query->where(function ($q) use ($referredSearch) {
                $q->where('users.name', 'like', "%{$referredSearch}%")
                  ->orWhere('users.email', 'like', "%{$referredSearch}%");
            });
        }

        // Get paginated results
        $referrals = $query->orderBy('referrals.created_at', 'desc')
                          ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'referrals' => $referrals->items(),
            'meta' => [
                'current_page' => $referrals->currentPage(),
                'last_page' => $referrals->lastPage(),
                'per_page' => $referrals->perPage(),
                'total' => $referrals->total()
            ]
        ]);
    }

    /**
     * Get the total count of referrals.
     *
     * @return JsonResponse
     */
    public function count()
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Count all referrals
        $count = Referral::count();

        return response()->json([
            'total_referrals' => $count
        ]);
    }

    /**
     * Get employee details.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getEmployeeDetails($id)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Get employee details
        $employee = Employee::with('user')->find($id);

        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }

        // Get referral count for this employee
        $referralCount = Referral::where('employee_id', $id)->count();

        return response()->json([
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'phone' => $employee->phone,
                'referral_code' => $employee->referral_code,
                'user_id' => $employee->user_id,
                'user' => $employee->user ? [
                    'id' => $employee->user->id,
                    'name' => $employee->user->name,
                    'email' => $employee->user->email,
                    'phone_number' => $employee->user->phone_number,
                    'id_number' => $employee->user->id_number,
                    'active' => $employee->user->active
                ] : null,
                'referral_count' => $referralCount
            ]
        ]);
    }

    /**
     * Get all referrals for a specific employee.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getEmployeeReferrals($id)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Check if employee exists
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }

        // Get all referrals for this employee
        $referrals = Referral::where('employee_id', $id)
            ->join('users', 'referrals.user_id', '=', 'users.id')
            ->select(
                'referrals.id',
                'referrals.created_at',
                'referrals.referral_code',
                'users.id as user_id',
                'users.name as user_name',
                'users.email as user_email',
                'users.phone_number as user_phone_number'
            )
            ->orderBy('referrals.created_at', 'desc')
            ->get();

        return response()->json([
            'referrals' => $referrals
        ]);
    }

    /**
     * Get referral tree for a specific employee.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function getReferralTree($id)
    {
        // Check if user is admin
        if (!auth()->user()->is_admin) {
            return response()->json([
                'message' => 'Unauthorized. Admin access required.'
            ], 403);
        }

        // Check if employee exists
        $employee = Employee::find($id);
        if (!$employee) {
            return response()->json([
                'message' => 'Employee not found'
            ], 404);
        }

        // Get all direct referrals for this employee
        $directReferrals = Referral::where('employee_id', $id)
            ->join('users', 'referrals.user_id', '=', 'users.id')
            ->select(
                'referrals.id',
                'referrals.created_at',
                'users.id as user_id',
                'users.name as user_name',
                'users.email as user_email'
            )
            ->orderBy('referrals.created_at', 'desc')
            ->get();

        // Build the referral tree
        $referralTree = [
            'employee' => [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'referral_code' => $employee->referral_code
            ],
            'direct_referrals' => $directReferrals,
            'total_referrals' => count($directReferrals)
        ];

        return response()->json([
            'referral_tree' => $referralTree
        ]);
    }
}
