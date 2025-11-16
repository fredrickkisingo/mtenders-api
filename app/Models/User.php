<?php

namespace App\Models;

use App\AdminCode;
use App\Employee;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\GeneratesUniqueId;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use Notifiable, GeneratesUniqueId, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'phone_number', 'id_number', 'unique_id', 'phone_number_verified_at', 'active', 'role_id', 'is_admin', 'surname', 'last_name', 'is_approved'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_approved' => 'boolean',
        'active' => 'boolean',
        'is_admin' => 'boolean',
        'phone_number_verified_at' => 'datetime',

    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];



    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function uniqueIdColumn()
    {
        return 'unique_id';
    }

    public function getInfo()
    {
        return [
            'id' => $this->id,
            'active' => $this->active,
            'name' => implode(' ', array_filter([
                $this->name,
                $this->surname,
                $this->last_name
            ])),
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'id_number' => $this->id_number,
            'otp_verified' => is_null($this->phone_number_verified_at) ? false : true,
            'is_admin' => $this->is_admin
        ];
    }

    public function parse()
    {
        $data = $this->getInfo();
        $data['role'] = $this->role_id != 0 ? $this->role->parse() : Role::find(2)->parse();
        $data['created_at'] = $this->created_at->format('Y-m-d');
        //if is employee fetch referral code
        $is_employee = Employee::where('user_id',$this->id)->first();
        $is_admin = $this->is_admin;
        if($is_employee){
            $data['is_employee']= true;
            $data['referral_code'] = $is_employee->referral_code;

        }else if($is_admin){
            $admin_code= AdminCode::where('user_id',$this->id)->first();
            if($admin_code){
                $data['referral_code'] = $admin_code->code;
            }

        }
        return $data;
    }

    public function codes()
    {
        return $this->hasMany(VerificationCode::class);
    }

    public function permissions()
    {
        return $this->role_id != 0 ? $this->role->parse()['permissions'] : Role::find(2)->parse()['permissions'];
    }

        public function hasRole($role)
    {
        return $this->roles()->where('name', $role)->exists();
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}
