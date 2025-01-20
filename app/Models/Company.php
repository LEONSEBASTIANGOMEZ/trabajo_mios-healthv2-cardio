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
        'type_id'
    ];



    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    /**
     * Relacion muchos a muchos entre empresas y procedimientos
     */
    public function procedures()
    {
        return $this->belongsToMany(Procedure::class, 'company_procedure');
    }
}
