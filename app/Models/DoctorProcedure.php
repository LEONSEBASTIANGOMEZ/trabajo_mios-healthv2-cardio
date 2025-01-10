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

    protected static function get_info_filter($request)
    {
        try {


            $speciality_id = $request->speciality ? $request->speciality : null;
            $ids = $request->doctor_id ? (array) $request->doctor_id : null;

            if (isset($request->number_id) && $request->number_id != '') {
                $ids = \DB::table('doctors')
                ->where('code', 'like', "%{$request->number_id}%")->pluck('id')->toArray();
            }
            if (isset($request->name) && $request->name != '') {
                $ids = \DB::table('doctors')
                ->where(\DB::raw('CONCAT(full_name)'),'like', "%{$request->name}%")->pluck('id')->toArray();
            }
            if (isset($request->medical_center_id) && $request->medical_center_id != '') {
                $speciality_ids = \DB::table('speciality_services')
                ->where('campaign_id', $request->medical_center_id)->get();

                if ($speciality_id != null) {
                    $speciality_ids = $speciality_ids->where('id',$speciality_id );
                }
                $speciality_id =  $speciality_ids->pluck('id')->toArray();
            }
            $speciality_id = isset($speciality_id) ? (array)$speciality_id : [];

            $doctor_ids = isset($ids) ? (array)$ids : [];

            $rep =  \DB::table('doctor_procedures AS dc')
            ->select(
                'doctor_id AS doc',
                'd.code',
                \DB::raw('CONCAT(d.full_name) as doctor_name'),
                \DB::raw('(SELECT DISTINCT GROUP_CONCAT(p.name)
                from doctor_procedures  where doctor_id = doc ) as doctor_tests'),

                \DB::raw('(select DISTINCT GROUP_CONCAT( DISTINCT  ss.name)
                from doctor_procedures  where doctor_id = doc ) as doctor_speciality'),

                \DB::raw('(select DISTINCT COUNT(procedure_id)
                from doctor_procedures  where doctor_id = doc ) as total_test'),

                \DB::raw('(select DISTINCT COUNT( DISTINCT  dc.speciality_id)
                from doctor_procedures  where doctor_id = doc ) as total_speciality '),

                \DB::raw('(select DISTINCT GROUP_CONCAT( DISTINCT  ss.campaign_id)
                from doctor_procedures  where doctor_id = doc ) as campaign_id'),
                \DB::raw('(select DISTINCT GROUP_CONCAT( DISTINCT  ca.name)
                from doctor_procedures  where doctor_id = doc ) as campaign_name')
                )
            ->join('doctors AS d', 'dc.doctor_id', '=', 'd.id')
            ->join('procedures AS p', 'dc.procedure_id', '=', 'p.id')
            ->join('speciality_services AS ss', 'dc.speciality_id', '=', 'ss.id')
            ->join('campaigns AS ca', 'ss.campaign_id', '=', 'ca.id')
            ->where(function ($query) use($doctor_ids,$speciality_id) {
                if(!empty($doctor_ids) && !is_null($doctor_ids)){
                    $query->whereIn('dc.doctor_id',$doctor_ids);
                }elseif (!empty($speciality_id) && !is_null($speciality_id)) {
                    $query->whereIn('dc.speciality_id',$speciality_id);
                }
                return $query;
            })
            ->groupBy('doc')
            ->get();

            $resp = $rep->map(function($data){
                return [
                    'doctor_name'=> $data->doctor_name,
                    'doctor_id'=> $data->doc,
                    'code'=>$data->code,
                    'id_number'=>$data->code,
                    'medical_center' => $data->campaign_name ?? 'Sin asignar',
                    'medical_center_id' =>$data->campaign_id ?? 'Sin asignar',
                    'total_speciality' => $data->total_speciality,
                    'doctor_speciality' => explode(",",$data->doctor_speciality),
                    'total_test' => $data->total_test,
                    'doctor_tests' =>  explode(",",$data->doctor_tests),
                ];
                });

            return $resp;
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
