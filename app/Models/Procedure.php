<?php

namespace App\Models;

use App\ProcedureSpecialityService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Procedure extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'name',
        'speciality_id',
        'data',
        'path_preparation',
        'code',
        'cups',
        'procedure_type'
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];

    protected $with = array('speciality_service', 'procedure_speciality_services');

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function procedure_speciality_services()
    {
        return $this->belongsToMany(SpecialityService::class, 'procedure_speciality_services', 'procedure_id', 'speciality_service_id');
    }

    public function doctor_procedure_quota(){
        return $this->hasMany(DoctorProcedureQuota::class);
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

    public function DoctorProcedure(){
        return $this->hasMany(DoctorProcedure::class);
    }

    public function procedureType() {
        return $this->belongsTo(Resource::class, 'procedure_type');
    }

    public function scopeProcedure($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('id',$id);
		}
		return $query;
	}
    public function scopeSpecialityId($query,$ids){
        if (!empty($ids) && !is_null($ids)) {
            return $query->whereHas('procedure_speciality_services', function ($query) use ($ids) {
                $query->whereIn('speciality_service_id', $ids);
            });
        }
        return $query;
	}

    protected static function get_list_procedures($request)
    {
        try {
            $speciality_id =  $request->speciality_id ? array_values(array_map('strval', (array) json_decode($request->speciality_id, true))) : null;

            if (isset($request->medical_center_id) && $request->medical_center_id != '' && is_null($speciality_id) ) {
                $speciality_id = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->pluck('id')->toArray();
            }

            $speciality_id = $speciality_id ?? [];

            $procedures = Procedure::procedure($request->procedure_id)
            ->specialityId($speciality_id)
            ->orderBy('name', 'ASC')
            ->get();

            $resp = $procedures->map(function($info){
                return [
                    'id' => $info->id,
                    'name'=> $info->name,
                    'code' =>$info->code,
                    'cups' =>$info->cups,
                    'concepto_facturacion' =>$info->concepto_facturacion ?? null,
                    'medical_center_name'=> $info->procedure_speciality_services[0]->campaign->name?? '',
                    'medical_center_id'=> $info->procedure_speciality_services[0]->campaign->id ?? '',
                    'speciality_service_name'=>$info->procedure_speciality_services->pluck('name')->implode(',')?? '',
                    'speciality_service_id'=> $info->procedure_speciality_services->pluck('id')->toArray()?? '',
                    'observation'=> $info->observation?? '',
                    'path_file_name'=> $info->path_file_name ?? null,
                    'fullPath'=> $info->path_preparation != null ? env('APP_URL').Storage::url($info->path_preparation) : null,
                    'procedure_type' => $info->procedure_type
                ];

                });
            return  $resp;
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }


    /**
     * Relacion muchos a muchos entre empresas y procedimientos
     */
    public function company()
    {
        return $this->belongsToMany(Company::class, 'company_procedure')->withTimestamps();
    }

}
