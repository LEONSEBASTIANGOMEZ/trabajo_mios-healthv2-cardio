<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DoctorProcedure extends Model
{

    use SoftDeletes;

    protected $fillable=[
        'doctor_id',
        'speciality_id',
        'procedure_id'
    ];

    protected $hidden=[
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $with = array('doctor','speciality_service','procedure');

    public function doctor(){
        return $this->belongsTo(Doctor::class);
    }

    public function speciality_service(){
        return $this->belongsTo(SpecialityService::class, 'speciality_id');
    }

    public function procedure(){
        return $this->belongsTo(Procedure::class, 'procedure_id');
    }

    public function scopeSpecialityId($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->whereIn('speciality_id',$id);
		}
		return $query;
	}
    public function scopeProcedureId($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->where('procedure_id',$id);
		}
		return $query;
	}
    public function scopeDoctorId($query,$id){
		if(!empty($id) && !is_null($id)){
			return $query->whereIn('doctor_id',$id);
		}
		return $query;
	}

    protected static function get_info_filter($request)
    {
        try {

            $speciality_id = $request->speciality_id ? $request->speciality_id : null;
            $ids = $request->doctor_id ? (array) $request->doctor_id : null;

            if (isset($request->number_id) && $request->number_id != '') {
                $ids = \DB::table('doctors')
                ->where('identification', 'like', "%{$request->number_id}%")->pluck('id')->toArray();
            }
            if (isset($request->medical_center_id) && $request->medical_center_id != '') {
                $speciality_id = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->pluck('id')->toArray();
            }
            $speciality_id = isset($speciality_id) ? $speciality_id : '';

            $doctor_ids = isset($ids) ? $ids : '';
            /**
             * Realizo la busqueda de acuerdo al filtro con un limite para agilizar la respuesta
             */
            $resp = DoctorProcedure::procedureId($request->procedure)
            ->specialityId((array)$speciality_id)
            ->doctorId($doctor_ids)
            ->limit(100)
            ->orderBy('doctor_id','DESC')->get()->toArray();

            /**
             * Realizo el conteo de acuerdo a la consulta, definiciendo como unico el id del doctor
             * de esta manera concozco los registros correctos de acuerdo al filtro
             */
            $count = DoctorProcedure::procedureId($request->procedure)
            ->specialityId($speciality_id)
            ->doctorId($doctor_ids)
            ->orderBy('doctor_id','DESC')->get()->unique('doctor_id')->count();

            return [
                'data' =>$resp,
                'total_items' => $count
            ];
        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }
    protected static function get_specialties_by_campaing($request)
    {
        try {

            if (isset($request->medical_center_id) && $request->medical_center_id != '' && $request->flag == 'speciality') {
                $speciality_id = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->pluck('id')->toArray();

                $speciality_id = isset($speciality_id) ? $speciality_id : '';;
                $resp = DoctorProcedure::specialityId($speciality_id)
                ->doctorId((array)$request->doctor_id)
                ->orderBy('doctor_id','DESC')->get()->toArray();

            }else {
                $resp = DoctorProcedure::specialityId((array)$request->speciality_id)
                ->doctorId((array)$request->doctor_id)
                ->orderBy('doctor_id','DESC')->get()->toArray();
            }

            return $resp;

        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }

}
