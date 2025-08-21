<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Contact_info extends Model
{
    
    protected $fillable = ['first_name','last_name','email','user_id','message','phone_number'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}


