<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Parameter extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'parameter_type_id'
    ];

    protected $with = array('parameter_type');

    protected $hidden = ['created_at','updated_at','deleted_at'];


    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22
    */
    public function parameter_type(){
        return $this->belongsTo(ParameterType::class);
    }


    public function schedule(){
        return $this->hasMany(Schedule::class);
    }

    public function tipification(){
        return $this->hasMany(Tipification::class,'id','action');
    }
}
