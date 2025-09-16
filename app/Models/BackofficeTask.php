<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BackofficeTask extends Model
{
    protected $table = 'backoffice_task';

    protected $fillable = [
        'description',  
        'item_code',    
        'item_type',   
    ];

}
