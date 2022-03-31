<?php

namespace App;

use App\Models\UserSpeciality;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'identification',
        'password'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    protected $with = array('speciality_service');


    public function user_speciality(){
        return $this->hashMany(UserSpeciality::class);
    }


}
