<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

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
}
