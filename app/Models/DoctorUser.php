<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorUser extends Model
{
    //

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

        /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */   
    public function doctor(){
        return $this->hasMany(Doctor::class);
    }

}
