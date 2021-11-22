<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Template extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'type',
        'key',
        'control_type',
        'label',
        'value',
        'required',
        'can_add',
        'options',
        'min_length',
        'max_length',
        'in_report',
        'preload',
        'is_father',
        'dependencies',
        'disabled',
        'cols',
        'edit_roles',
        'see_roles'
      
    ];



    protected $hidden = ['created_at','updated_at','deleted_at'];


    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22        
    */
    public function configuration_value_control_type(){
        return $this->belongsTo(ConfigurationValue::class);
    }

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22    
    */
    public function configuration_value_type(){
        return $this->belongsTo(ConfigurationValue::class);
    }    

    /*Relacion uno a muchos
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22   
    */
    public function campaign(){
        return $this->hasMany(Campaign::class); 
    }      
}
