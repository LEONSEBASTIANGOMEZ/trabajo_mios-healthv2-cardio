<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tipification extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'action',
    ];

    protected $hidden = ['created_at','updated_at','deleted_at'];

    protected $with = array('action_object');

    public function action_object(){
        return $this->belongsTo(Parameter::class, 'action');
    }

    public function history(){
        return $this->hasMany(History::class);
    }
}
