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
    * @author:  Yanelis Sardoth Blanchar
    */
    public function template(){
        return $this->belongsTo(Template::class);
    }

    public function campaign_user(){
        return $this->hasMany(CampaignUser::class);
    }
}
