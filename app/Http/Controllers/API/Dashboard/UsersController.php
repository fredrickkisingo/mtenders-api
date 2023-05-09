<?php

namespace App\Http\Controllers\API\Dashboard;

use App\Agent;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Role;
use Illuminate\Support\Facades\Validator;
use App\Mail\TemporaryPassword;
use App\Notifications\SendPassword;
use App\Referral;
use Illuminate\Support\Facades\Mail;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $this->authorize('viewAny', User::class);
        

        //if user is of role admin return all users else if is agent return only users under him
        if(auth()->user()->role->name == "Admin" || auth()->user()->role->name == "admin"){

            return [
                'users' => User::with('role')->get(['id', 'name', 'email', 'phone_number'])
            ];

        }else if(auth()->user()->role->name == "Agent" || auth()->user()->role->name == "agent"){
            //get the logged in user
            $agent = Agent::where('user_id', auth()->user()->id)->first();
            \Log::info($agent);

            //get all the users under him
            $referrals = Referral::where('agent_id', $agent->id)->get();
            \Log::info($referrals);

                    $users = [];
           foreach ($referrals as $referral) {
            $user = User::where('id', $referral->user_id)->first(['id', 'name', 'email', 'phone_number']);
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
            'users' => User::with('role')->get(['id', 'name', 'email', 'phone_number'])
        ];
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $this->authorize('create', User::class);

        return Role::get(['id', 'name']);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->authorize('create', User::class);

    
        // $request->validate([
        //     'name' => 'required',
        //     'id_number' => 'required',
        //     'phone_number' => 'required',
        //     'role_id' => 'required',
        //     'email' => 'required|string|email|max:191|unique:users'
        // ]);

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'id_number' => 'required',
            'phone_number' => 'required',
            'role_id' => 'required',
            'email' => 'required|string|email|max:191|unique:users'
        ]);

        //if validation fails return error message
        if($validator->fails()){

            return response()->json([
                'message' => 'The given data was invalid.',
                'errors' => $validator->errors()
            ]);
        }


        $data = $request->all();
        $rand_string= Str::random(10);
        $data['password'] = Hash::make($rand_string);


        $user = User::create($data);

        //send the user an email containing the temporary password
        // Send email with temporary password
       
        //decrypt the password
       
        
        $details = [
            'user_name' => $user->name,
            'email'=>$user->email,
            'password'=>$rand_string,
            'role_name'=>$request->role_name
        ];

        $user->notify(new SendPassword($details, $user->email));

        //check if the logged in user is an agent in order to create the user as a referral under him
        if(auth()->user()->role->name == "Agent" || auth()->user()->role->name == "agent"){

            //get the logged in user
            $agent = Agent::where('user_id', auth()->user()->id)->first();
            $new_referal= new Referral();
            $new_referal->user_id = $user->id;
            $new_referal->agent_id = $agent->id;
            $new_referal->referral_code = $agent->referral_code;
            $new_referal->save();
           
        }

        //check if the user  is an agent
        if($request->role_name == 'Agent' || $request->role_name == 'agent'){
           //create that agent into the agent model
              $agent = new Agent();
                $agent->user_id = $user->id;
                $agent->phone= $request->phone_number;
                $agent->name= $request->name;
                $agent->email= $request->email;
                $agent->referral_code = $request->referal_code;
                $agent->save();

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
     * @return \Illuminate\Http\Response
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
