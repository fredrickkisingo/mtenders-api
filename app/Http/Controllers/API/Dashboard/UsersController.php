<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Agent;
use App\AdminCode;
use App\Employee;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Notifications\SendPassword;
use App\Notifications\NewUserForApproval;
use Illuminate\Support\Facades\Notification;
use App\Referral;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return array
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);

        //if user is of role admin return all users else if is agent return only users under him
        if(auth()->user()->role->name === "Admin" || auth()->user()->role->name === "admin"){

            return [
                'users' => User::with('role')->get(['id',
                    DB::raw("TRIM(CONCAT_WS(' ', users.name, users.surname, users.last_name)) AS name")
                    , 'email', 'phone_number'])
            ];

        }

        if(auth()->user()->role->name === "Agent" || auth()->user()->role->name == "agent"){
            //get the logged-in user
            $agent = Agent::where('user_id', auth()->user()->id)->first();

            //get all the users under him
            $referrals = Referral::where('agent_id', $agent->id)->get();

                    $users = [];
           foreach ($referrals as $referral) {
            $user = User::where('id', $referral->user_id)->first(['id',
                DB::raw("TRIM(CONCAT_WS(' ', users.name, users.surname, users.last_name)) AS name")
                , 'email', 'phone_number']);
            if ($user) {
                array_push($users, $user);
            }
        }

        if (empty($users)) {
            return [];
        } else {
            return [
                'users' => $users
            ];
        }

        }

        return [
            'users' => User::with('role')->get(['id',
                DB::raw("TRIM(CONCAT_WS(' ', users.name, users.surname, users.last_name)) AS name"),
                'email', 'phone_number'])
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        $this->authorize('create', User::class);

        return Role::get(['id', 'name']);
    }

    /**
     * Generate a unique referral code for admins
     *
     * @return JsonResponse
     */
    public function generateAdminUniqueCode(): ?JsonResponse
    {
        if(auth()->user()->is_admin) {
            $user = auth()->user();
            $code = $this->generateUniqueEmployeeCode(true);

            // Store the code in the AdminCodes table
            AdminCode::create([
                'code' => $code,
                'user_id' => $user->id
            ]);

            return response()->json(['code' => $code]);
        } else {
            return response()->json(['error'=>'User not permitted to perform this function'],401);
        }
    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return Response
     */
    /**
     * Store a newly created user in storage and mark as pending approval.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'id_number' => 'required',
            'phone_number' => 'required',
            'role_id' => 'required',
            'email' => 'required|string|email|max:191|unique:users',
            'referral_code' => 'sometimes|string'
        ]);

        if($validator->fails()){
            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create the user with default inactive status
        $data = $request->all();
        $rand_string = Str::random(10);
        $data['password'] = Hash::make($rand_string);
        $data['is_approved'] = false; // Mark as pending approval
        $data['active'] = false; // Keep inactive until approved

        $user = User::create($data);

        // Send email with temporary password (only sent when approved)
        $details = [
            'user_name' => $user->name,
            'email' => $user->email,
            'password' => $rand_string,
            'role_name' => $request->role_name
        ];

        // Notify admins + users with roles of approvers about the new user needing approval

        $admins = User::where('is_admin', true)->get();

        $approvers = User::whereHas('role',function($query){
            $query->where('name','approver');
        })->with('role')->get();
    $recipients = $admins->merge($approvers)->unique('id');

    Notification::send($recipients, new NewUserForApproval($user));

        //check if the logged-in user is an agent in order to create the user as a referral under him
        if((auth()->user()->role->name === "Agent") || (auth()->user()->role->name === "agent")){

            //get the logged-in user
            $agent = Agent::where('user_id', auth()->user()->id)->first();
            $new_referal= new Referral();
            $new_referal->user_id = $user->id;
            $new_referal->agent_id = $agent->id;
            $new_referal->referral_code = $agent->referral_code;
            $new_referal->save();

        }

        //check if the user is an agent
        if($request->role_name === 'Agent' || $request->role_name === 'agent'){
           //create that agent into the agent model
              $agent = new Agent();
                $agent->user_id = $user->id;
                $agent->phone= $request->phone_number;
                $agent->name= $request->name;
                $agent->email= $request->email;
                $agent->referral_code = $request->referal_code;
                $agent->save();
        }


        //check if user joined with a referral code
        if ($request->has('referral_code')) {
            //find the agent with this referral code
            $agent = Agent::where('referral_code', $request->referral_code)->first();

            if ($agent) {
                //create new referral record
                $new_referral = new Referral();
                $new_referral->user_id = $user->id;
                $new_referral->agent_id = $agent->id;
                $new_referral->referral_code = $agent->referral_code;
                $new_referral->save();
            }

            //find the employee with this referral code,if so  then save the referral
            $employee = Employee::where('referral_code', $request->referral_code)->first();
            if($employee){
                $new_employee_referral = new Referral();
                $new_employee_referral->user_id = $user->id;
                $new_employee_referral->employee_id = $employee->id;
                $new_employee_referral->referral_code = $employee->referral_code;
                $new_employee_referral->is_admin_referral= false;
                $new_employee_referral->save();
            }

            //find admin with referral cod if so, save details
            $admin_code = AdminCode::where('code', $request->referral_code)->first();
            if ($admin_code) {
                $new_employee_referral = new Referral();
                $new_employee_referral->user_id = $user->id;
                $new_employee_referral->admin_id = $admin_code->user_id;
                $new_employee_referral->referral_code = $admin_code->code;
                $new_employee_referral->is_admin_referral= true;
                $new_employee_referral->save();
            }


        }


        //check if the user is an employee
        if($request->role_name === 'Employee' || $request->role_name === 'employee'){
            $referralCode = $this->generateUniqueEmployeeCode();

            $employee = new Employee();
            $employee->user_id = $user->id;
            $employee->phone = $request->phone_number;
            $employee->name = $request->name;
            $employee->email = $request->email;
            $employee->referral_code = $referralCode;
            $employee->save();
        }
        return $user->id;
    }


    public function activateUser(Request $request){

        User::where('id', $request->userid)->update([
            'active' => 1
        ]);

        return response ()->json([
            'message' => 'User Activated Successfully'
        ]);
    }

    public function suspendUser(Request $request){

        User::where('id', $request->userid)->update([
            'active' => 0
        ]);

        return response ()->json([
            'message' => 'User Suspsended'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show(User $user)
    {
        $this->authorize('view', $user);

        return $user->parse();
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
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
     * @return JsonResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $this->authorize('update', $user);

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'surname' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:users,email,' . $id,
            'phone_number' => 'sometimes|required|string|max:20|unique:users,phone_number,' . $id,
            'id_number' => 'sometimes|required|string|max:20|unique:users,id_number,' . $id,
            'role_id' => 'sometimes|required|exists:roles,id',
            'active' => 'sometimes|boolean',
            'is_admin' => 'sometimes|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user->update($validator->validated());

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->parse()
        ]);
    }

    /**
     * Get all users pending approval.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function pendingApproval(): JsonResponse
    {
        $this->authorize('viewAny', User::class);

        $users = User::where('is_approved', 0)
            ->get(['id', 'name', 'email', 'phone_number', 'role_id', 'created_at']);

        return response()->json(['users' => $users]);
    }

public function pendingApprovalShow($user)
{
        $this->authorize('viewAny', User::class);

            $user = User::where('users.id',$user)->where('is_approved', 0)
                ->leftJoin('roles', 'roles.id', '=', 'users.role_id')
                ->addSelect([
                    'users.id as id',
                    'users.name as name',
                    'users.email as email',
                     'users.id_number as id_number',
                    'users.phone_number as phone_number',
                    'roles.name as role',
                    'users.created_at as created_at',
                ])->get();
                return response()->json(['user'=>$user]);
    }

    /**
     * Approve a pending user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function approve($id)
    {
        $this->authorize('approve', User::class);

        $user = User::findOrFail($id);

        if ($user->is_approved) {
            return response()->json(['message' => 'User is already approved'], 400);
        }

        $user->update([
            'is_approved' => true,
            'active' => true
        ]);

        // Send welcome email with credentials
        $rand_string = Str::random(10);
        $user->password = Hash::make($rand_string);
        $user->save();

        $details = [
            'user_name' => $user->name,
            'email' => $user->email,
            'password' => $rand_string,
            'role_name' => $user->role->name ?? 'User'
        ];

        $user->notify(new SendPassword($details, $user->email));

        return response()->json(['message' => 'User approved successfully']);
    }

    /**
     * Reject a pending user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function reject($id)
    {
        $this->authorize('approve', User::class);

        $user = User::findOrFail($id);

        if ($user->is_approved) {
            return response()->json(['message' => 'User is already approved'], 400);
        }

        // You might want to notify the user their account was rejected
        // $user->notify(new AccountRejected());

        $user->delete();

        return response()->json(['message' => 'User rejected successfully']);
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

    /**
     * Generate a unique referral code for employees or admins
     *
     * @param bool $isAdmin Whether the code is for an admin
     * @return string
     */
    private function generateUniqueEmployeeCode($isAdmin = false)
    {
        $code = $this->generateNewCode();

        $existingEmployee = Employee::where('referral_code', $code)->exists();
        $existingAdminCode = AdminCode::where('code', $code)->exists();

        // Check if code exists in either Employee or AdminCode tables
        if (($existingEmployee && !$isAdmin) || $existingAdminCode) {
            return $this->generateUniqueEmployeeCode($isAdmin);
        }

        return $code;
    }

    /**
     * Generate a new random 6-digit code
     *
     * @return int
     */
    private function generateNewCode(): int
    {
        return mt_rand(100000, 999999);
    }
}
