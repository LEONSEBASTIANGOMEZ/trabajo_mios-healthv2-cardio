<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParameterType extends Model
{
    //
    use SoftDeletes;
    protected $fillable = [
        'name'
    ];



    protected $hidden = ['created_at','updated_at','deleted_at'];

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */    
    public function parameter(){
        return $this->hasMany(Parameter::class);
    } 
}
