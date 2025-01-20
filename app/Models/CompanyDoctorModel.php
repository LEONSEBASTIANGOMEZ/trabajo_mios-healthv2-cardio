<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyDoctorModel extends Model
{

    #use SoftDeletes;
    protected $table = 'company_doctor'; 
    protected $fillable = [
        'id_doctor',
        'id_company',
    ];
}
