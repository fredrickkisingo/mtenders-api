<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Http\Controllers\Controller;
use App\Referral;
use App\Employee;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EmployeeReferralsController extends Controller
{
    /**
     * Display a listing of the referrals for the authenticated employee.
     *
     * @return JsonResponse
     */
    public function index()
    {
        $user = auth()->user();

        // Find the employee record for this user
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'message' => 'You are not registered as an employee'
            ], 403);
        }

        // Get all referrals for this employee latest first
        $referrals = Referral::where('employee_id', $employee->id)->latest()->get();

        // Get the user details for each referral
        $referredUsers = [];
        foreach ($referrals as $referral) {
            $referredUser = User::find($referral->user_id);
            if ($referredUser) {
                $referredUsers[] = [
                    'id' => $referredUser->id,
                    'name' => implode(' ', array_filter([
                        $referredUser->name,
                        $referredUser->surname,
                        $referredUser->last_name
                    ])),                    'email' => $referredUser->email,
                    'phone_number' => $referredUser->phone_number,
                    'referral_id' => $referral->id,
                    'referral_date' => $referral->created_at->format('Y-m-d H:i:s')
                ];
            }
        }

        return response()->json([
            'referrals' => $referredUsers,
            'total' => count($referredUsers)
        ]);
    }

    /**
     * Display the specified referral details.
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function show($id)
    {
        // Get the authenticated user
        $user = auth()->user();

        // Find the employee record for this user
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'message' => 'You are not registered as an employee'
            ], 403);
        }

        // Get the specific referral
        $referral = Referral::where('id', $id)
            ->where('employee_id', $employee->id)
            ->first();

        if (!$referral) {
            return response()->json([
                'message' => 'Referral not found or you do not have permission to view it'
            ], 404);
        }

        // Get the referred user details
        $referredUser = User::find($referral->user_id);

        if (!$referredUser) {
            return response()->json([
                'message' => 'Referred user not found'
            ], 404);
        }

        return response()->json([
            'referral' => [
                'id' => $referral->id,
                'referral_code' => $referral->referral_code,
                'created_at' => $referral->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $referral->updated_at->format('Y-m-d H:i:s'),
                'user' => [
                    'id' => $referredUser->id,
                    'name' => implode(' ', array_filter([
                        $referredUser->name,
                        $referredUser->surname,
                        $referredUser->last_name
                    ])),
                    'email' => $referredUser->email,
                    'phone_number' => $referredUser->phone_number,
                    'id_number' => $referredUser->id_number,
                    'created_at' => $referredUser->created_at->format('Y-m-d')
                ]
            ]
        ]);
    }

    /**
     * Get the total count of referrals for the authenticated employee.
     *
     * @return JsonResponse
     */
    public function count()
    {
        // Get the authenticated user
        $user = auth()->user();

        // Find the employee record for this user
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return response()->json([
                'message' => 'You are not registered as an employee'
            ], 403);
        }

        // Count all referrals for this employee
        $count = Referral::where('employee_id', $employee->id)->count();

        return response()->json([
            'total_referrals' => $count
        ]);
    }
}
