<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Client extends Model
{
    use SoftDeletes;

    protected $fillable=[
        'identification',
        'data'
    ];

    protected $hidden= ['created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'data' => 'array'
    ];

    public function schedule(){
        return $this->hasMany(Schedule::class);
    }

    public function history(){
        return $this->hasMany(History::class);
    }

    public function temporal_schedule(){
        return $this->hasMany(TemporalSchedule::class);
    }        
}
