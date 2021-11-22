<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ConfigurationValue extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'configuration_type_id'
    ];



    protected $hidden = ['created_at','updated_at','deleted_at'];


    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22      
    */
    public function configuration_type(){
        return $this->belongsTo(ConfigurationType::class);
    }

    /*Relacion uno a muchos
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22   
    */
    public function template_type(){
        return $this->hasMany(Template::class); 
    }     

    /*Relacion uno a muchos
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22    
    */
    public function template_control_type(){
        return $this->hasMany(Template::class); 
    }     
}
