<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EntityService extends Model
{
    protected $fillable= [
        'entity_id',
        'specialityService_id'
    ];

    /**
     * Get the user associated with the EntityService
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function entiy(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'entity_id');
    }

    public function speciality(): HasOne
    {
        return $this->hasOne(Entity::class, 'id', 'specialityService_id');
    }
}
