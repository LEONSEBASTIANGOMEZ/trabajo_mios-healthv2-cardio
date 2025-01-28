<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyProcedureModel extends Model
{

    #use SoftDeletes;
    protected $table = 'company_procedure';
    protected $fillable = [
        'company_id',
        'procedure_id',
        'created_at',
        'type_company'
    ];

    /**
     * Procedimiento por especialidad de la relación
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function procedure()
    {
        return $this->belongsTo(ProcedureSpecialityService::class, 'id', 'procedure_id');
    }

    /**
     * Empresa de la relación
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
