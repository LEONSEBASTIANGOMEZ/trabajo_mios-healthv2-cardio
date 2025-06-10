<?php

namespace App\Models;

use App\Models\Campaign;
use App\Models\Procedure;
use App\Models\SpecialityService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcedureSpecialityService extends Model
{

    use SoftDeletes;

    protected $fillable=[
        'procedure_id',
        'speciality_service_id',
        "type_company"
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    public function campaign(){
        return $this->belongsTo(Campaign::class);
    }

    public function procedure()
    {
        return $this->belongsTo(Procedure::class);
    }

    public function specialty()
    {
        return $this->belongsTo(SpecialityService::class, "speciality_service_id", "id");
    }

    /**
     * Conceptos de facturación
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function billingConcepts()
    {
        return $this->belongsTo(Resource::class, "billing_concepts", "id");
    }

}
