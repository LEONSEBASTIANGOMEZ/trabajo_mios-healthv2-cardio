<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Company extends Model
{

    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'state_agreement',
        'type_id',
        'state_pediatric',
        'state_adults',
    ];



    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $with = ['resources'];

    /**
     * Relacion muchos a muchos entre empresas y procedimientos
     */
    public function procedures()
    {
        return $this->belongsToMany(Procedure::class, 'company_procedure')->withTimestamps()->whereNull('company_procedure.deleted_at');;
    }

    public function resources()
    {
        return $this->hasOne(Resource::class,'id','type_id');
    }


    /**
       * Scope a query to include only the selected type.
       * @author:  Angie Julieth Vargas
       * Fecha creación : 2025/01/20
       * @param  \Illuminate\Database\Eloquent\Builder  $query
       * @return \Illuminate\Database\Eloquent\Builder
       */
      public function scopeType($query,$type)
      {
        if(isset($type)){ 
            return $query->where('type_id','=',$type);         
        }
        
      }

       /**
       * Scope a query to include only the selected name.
       * @author:  Angie Julieth Vargas
       * Fecha creación : 2025/01/20
       * @param  \Illuminate\Database\Eloquent\Builder  $query
       * @return \Illuminate\Database\Eloquent\Builder
       */
      public function scopeName($query,$name)
      {
        if(isset($name)){ 
            return $query->where('name','like','%'.$name.'%');         
        }
        
      }

      public static function relationProcedures($procedures,$company,$state_adults,$state_pediatric){
        try {
           

            $types = [
                'ADULTO' => $state_adults,
                'PEDIATRICO' => $state_pediatric,
            ];

            $syncData = [];

            foreach ($types as $type => $state) {

                $procedures_exist = DB::table('company_procedure')
                ->where('company_id', $company)
                ->where('type_company', $type)
                ->get()
                ->pluck('procedure_id')
                ->toArray(); // Procedimientos ya registrados
                $procedures_exist = array_unique($procedures_exist);

                if ($state) {
                    DB::table('company_procedure')
                    ->where('company_id', $company)
                    ->whereIn('procedure_id', $procedures)
                    ->where('type_company', $type)
                    ->update([
                        'state_procedure' => 'CONTRATO INSTITUCIONAL',
                        'updated_at' => now(),
                    ]);

                    /** los nuevos */
                    $newProcedures = array_diff($procedures, $procedures_exist);
                    
                    foreach ($newProcedures as $value) {
                        DB::table('company_procedure')->insert([
                            'company_id' => $company,
                            'procedure_id' => $value,
                            'type_company' => $type,
                            'state_procedure' => 'CONTRATO INSTITUCIONAL',
                            'created_at' => now(),
                        ]);
                    }
                   
                     // Identificar procedimientos no sincronizados
                    $unsyncedProcedures = array_diff($procedures_exist, $procedures);

                    if (!empty($unsyncedProcedures)) {
                        DB::table('company_procedure')
                            ->where('company_id', $company)
                            ->whereIn('procedure_id', $unsyncedProcedures)
                            ->where('type_company', $type)
                            ->update(['state_procedure' => 'NO CONTRATADO']);
                    }
                }else{
                    DB::table('company_procedure')
                            ->where('company_id', $company)
                            ->whereIn('procedure_id', $procedures_exist)
                            ->where('type_company', $type)
                            ->update(['state_procedure' => 'NO CONTRATADO']);
                }
            }

            return true;
        } catch (\Throwable $th) {
            throw $th;
        }
      }
}
