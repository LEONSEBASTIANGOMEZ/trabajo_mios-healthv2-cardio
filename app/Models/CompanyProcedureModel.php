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
    ];
}
