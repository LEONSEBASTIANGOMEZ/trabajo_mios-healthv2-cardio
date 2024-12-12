<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Campaign extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'code'
    ];



    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];


    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */
    public function speciality()
    {
        return $this->belongsTo(SpecialityService::class);
    }

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */
    public function campaign_user()
    {
        return $this->hasMany(CampaignUser::class);
    }

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */
    public function consulting_room()
    {
        return $this->hasMany(ConsultingRoom::class);
    }

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */
    public function temporal_schedule()
    {
        return $this->hasMany(TemporalSchedule::class);
    }

    /*Relacion uno a muchos inversa
    * @author:  Yanelis Sardoth Blanchar
    */
    public function schedule()
    {
        return $this->hasMany(Schedule::class);
    }
}
