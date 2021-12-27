<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use phpDocumentor\Reflection\Types\This;

class CampaignUser extends Model
{
    //
    use SoftDeletes;

    protected $fillable= [
        'campaign_id',
        'user_id'
    ];

    protected $with = array('campaign');

    protected $hidden=['created_at', 'updated_at', 'deleted_at'];

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/11/22
    */
    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }

}
