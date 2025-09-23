<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table = 'locations';

    protected $fillable = [
        'code',
        'address',
    ];

    public function consultingRooms()
    {
        return $this->hasMany(ConsultingRoom::class, 'location', 'id');
    }
}
