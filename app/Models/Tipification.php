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

    public function action(){
        return $this->belongsTo(Parameter::class, 'action');
    }

}
