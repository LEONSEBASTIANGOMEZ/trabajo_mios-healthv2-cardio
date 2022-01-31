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
                "name" => "Tipo documento",
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "Estado cita",
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "Acción",
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "Entidad M.P.",
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ]

        ];

        ParameterType::insert($parametersType);
    }
}
