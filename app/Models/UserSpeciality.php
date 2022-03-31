<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserSpeciality extends Model
{
    //

    use SoftDeletes;

    protected $fillable=[
        'user_id',
        'speciality_id'

    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','speciality_service');

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

}
