<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $fillable = [
        'name', 'email_address', 'unique_id','physical_address','postal_address'
    ];

    protected $table='banks';

    public function parse()
    {
        return [
            'name' => $this->name,
            'id' => $this->id,
            'email_address' => $this->email_address,
            'unique_id' => $this->unique_id,
            'physical_address'=>$this->phyiscal_address,
            'postal_address'=>$this->postal_address
        ];
    }

}
