<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TabHomologationResource extends Model
{
 
    protected $table = 'tab_homologation_resources';

    
    protected $fillable = [
        'id_padre',
        'id_hijo',
    ];


    public function padre()
    {
        return $this->belongsTo(Resource::class, 'id_padre');
    }

    
    public function hijo()
    {
        return $this->belongsTo(Resource::class, 'id_hijo');
    }
}
