<?php

namespace App\Exports;

use App\Models\FormAnswer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;


$headers2 = [];

class ConfirmationsExport implements FromCollection, WithHeadings
{

  use Exportable;

    public $ids;
    public $rows;


    public function __construct($rows, $headers)
    {
        $this->rows = $rows;
        $this->headers = $headers;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
      return collect($this->rows);
    }

    public function headings(): array
    {
        return $this->headers;
    }
}
