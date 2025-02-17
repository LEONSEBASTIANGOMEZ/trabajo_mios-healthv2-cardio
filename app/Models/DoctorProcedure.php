<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Query\Builder;

class DoctorProcedure extends Model
{

    use SoftDeletes;

    protected $fillable=[
        'doctor_id',
        'speciality_id',
        'procedure_id',
        'valor_cita'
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

    /**
     * Filtrado por especialidad
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @param \Illuminate\Database\Query\Builder $query
     * @param null|int $specialtyId
     * @return Builder|void
     */
    public function scopeSpecialtyFilter(Builder $query, ?int $specialtyId)
    {
        if ($specialtyId) {
            return $query->where("doctor_procedures.speciality_id", $specialtyId);
        }
    }

    protected static function get_specialties_by_campaing($request)
    {
        try {

            if (isset($request->medical_center_id) && $request->medical_center_id != '' && $request->flag == 'speciality') {
                $speciality_id = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->pluck('id')->toArray();

                $speciality_id = isset($speciality_id) ? $speciality_id : '';
                $resp = DoctorProcedure::specialityId($speciality_id)
                ->doctorId((array)$request->doctor_id)
                ->orderBy('doctor_id','DESC')->get()->toArray();

            }else {
                $speciality_id = $request->speciality_id != '' ? (array) $request->speciality_id : '';
                $doctor_id = $request->doctor_id != '' ? (array) $request->doctor_id : '';

                $resp = DoctorProcedure::specialityId($speciality_id)
                ->doctorId($doctor_id)
                ->orderBy('doctor_id','DESC')->get()->toArray();
            }

            return $resp;

        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }

    protected static function get_new_doctors($request)
    {
        try {

            /* select * from miosv2_health_08112022.doctor_procedures dp
            RIGHT JOIN miosv2_health_08112022.doctors d ON dp.doctor_id = d.id
            WHERE dp.doctor_id IS NUll; */

            $doctors = \DB::table('doctor_procedures')
            ->rightJoin('doctors', 'doctor_procedures.doctor_id', '=', 'doctors.id')
            ->whereNull('doctor_procedures.doctor_id')
            ->orderBy('doctors.id','DESC')
            ->get();

            $resp = $doctors->map(function($data){
                return  [
                    'doctor_name'=> $data->full_name ?? '',
                    'doctor_id'=> $data->id ?? '',
                    'id_number'=> $data->code ?? '',
                    'code'=> $data->code ?? '',
                    'medical_center' => '',
                    'medical_center_id' => '',
                    'total_speciality' => 0,
                    'doctor_speciality' => '',
                    'total_test' =>0,
                    'doctor_tests' => '',
                ];
                });

            return $resp->toArray();

        } catch (Exception $e) {
            return array("error"=>true,'msg'=>$e->getMessage());
        }

    }


}
