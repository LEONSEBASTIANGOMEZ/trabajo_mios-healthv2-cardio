<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EntityService extends Model
{
    protected $fillable= [
        'entity_id',
        'specialityService_id'
    ];
}
