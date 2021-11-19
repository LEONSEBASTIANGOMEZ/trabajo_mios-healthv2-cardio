<?php

namespace App\Exports;

use App\Models\Management;
use Maatwebsite\Excel\Concerns\FromCollection;

class InfoManagementExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */

    protected $management_id;

    public function __construct($management_id){
        $this->management_id = $management_id;
    }

    public function collection()
    {
        $management = Management::where('id', $this->management_id)->get();
        return $management;
    }
}
