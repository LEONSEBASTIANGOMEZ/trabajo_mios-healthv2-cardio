<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AgreementTypeDoctorSchedule extends Model
{
    /**
     * Tipo de convenio
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function agreementTypes()
    {
        return $this->belongsTo(Resource::class, "agreement_type", "id");
    }

    /**
     * Programación del doctor
     * @author Edwin David Sánchez Balbín <szcode0@gmail.com>
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function doctorSchedule()
    {
        return $this->belongsTo(DoctorSchedule::class);
    }
}
