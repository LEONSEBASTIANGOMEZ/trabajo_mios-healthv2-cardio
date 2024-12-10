<?php

namespace App\Imports;

// use App\Client;
// use App\Models\Client;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ClientsImport implements ToCollection
{
    public function collection(Collection $rows)
    {

    }
}
