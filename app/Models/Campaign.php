<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'template_id'
    ];



    protected $hidden = ['created_at','updated_at','deleted_at'];


    /*Relacion uno a muchos inversa
    * Tipo parámetro general= CAM
    * @author:  Cesar Augusto Cuellar Dussan
    */
    public function template(){
        return $this->belongsTo(Template::class);
    }
}
