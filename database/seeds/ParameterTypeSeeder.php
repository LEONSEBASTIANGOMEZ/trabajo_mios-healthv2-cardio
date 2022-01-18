<?php

use App\Models\ParameterType;
use Illuminate\Database\Seeder;

class ParameterTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parametersType= 
        [
            [
                "name" => "Tipo documento"
            ],
            [
                "name" => "Estado cita"
            ],
            [
                "name" => "Acción"
            ],
            [
                "name" => "Entidad M.P."
            ]

        ];

        ParameterType::insert($parametersType);
    }
}
