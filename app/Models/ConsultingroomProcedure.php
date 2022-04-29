<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ConsultingroomProcedure extends Model
{
    protected $fillable= [
        'consultingRoom_id',
        'procedure_id'
    ];

    /**
     * Get the consultingroom associated with the ConsultingroomProcedure
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function consultingroom(): HasOne
    {
        return $this->hasOne(ConsultingRoom::class, 'id', 'consultingRoom_id');
    }

    /**
     * Get the consultingroom associated with the ConsultingroomProcedure
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function procedure(): HasOne
    {
        return $this->hasOne(Procedure::class, 'id', 'procedure_id');
    }
}
