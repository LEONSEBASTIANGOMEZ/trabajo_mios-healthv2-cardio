<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'data'    
    ];



    protected $hidden = ['created_at','updated_at','deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];


    /*Relacion uno a muchos
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22   
    */
    public function speciality_service(){
        return $this->hasMany(SpecialityService::class); 
    }      


}
