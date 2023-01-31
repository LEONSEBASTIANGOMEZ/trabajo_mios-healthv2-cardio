<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{

    use SoftDeletes;

    protected $fillable = [
        'email',
        'first_name',
        'last_name',
        'doctor_id',
        'identification'
    ];

    protected $hidden = [
        'password'
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            "user_id" => $this->id
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Roles::class, 'role_users',"user_id","role_id")->withPivot('campaign_id');;
    }

}
