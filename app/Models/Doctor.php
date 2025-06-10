<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    //

    use SoftDeletes;

    protected $fillable = [
        'code',
        'full_name',
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    protected $with = array('speciality_service','consulting_room');


    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function consulting_room(){
        return $this->belongsTo(ConsultingRoom::class);
    }


    public function schedule(){
        return $this->hasMany(Schedule::class);
    }

    public function history(){
        return $this->hasMany(History::class);
    }
    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }

    /**
     * Summary of procedures
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function procedures(): BelongsToMany
    {
        return $this->belongsToMany(
            Procedure::class,
            "doctor_procedures",
            "doctor_id",
            "procedure_id",
            "id",
            "id"
        );
    }

    /**
     * Summary of specialties
     * @return BelongsToMany
     */
    public function specialties()
    {
        return $this->belongsToMany(
            SpecialityService::class,
            "doctor_procedures",
            "doctor_id",
            "speciality_id",
            "id",
            "id",
        );
    }

     /**
     * Relacion muchos a muchos entre doctores y convenios
     */
    public function agreement()
    {
        return $this->belongsToMany(Resource::class, 'doctor_resourse','doctor_id','agreement_type')->withTimestamps()->whereNull('doctor_resourse.deleted_at');;
    }


}
