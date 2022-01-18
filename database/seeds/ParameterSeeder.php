<?php
use App\Models\Parameter;
use Illuminate\Database\Seeder;

class ParameterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $parameters= 
        [
            [
                "name" => "Cédula de ciudadanía",
                "parameter_type_id" => 1
            ],

            [
                "name" => "Cedula Extranjera",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Pasaporte",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Tarjeta de indentidad",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Registro Civil",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Adulto sin Identificar",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Menor sin indentificar",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Número único",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Pasaporte adulto",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Permiso especial de permanencia",
                "parameter_type_id" => 1
            ],
            [
                "name" => "Sin agendar",
                "parameter_type_id" => 2
            ],
            [
                "name" => "Agendado",
                "parameter_type_id" => 2
            ],
            [
                "name" => "Confirmado",
                "parameter_type_id" => 2
            ],
            [
                "name" => "Cancelada",
                "parameter_type_id" => 2
            ],
            [
                "name" => "Agendar",
                "parameter_type_id" => 3
            ],
            [
                "name" => "Cancelar",
                "parameter_type_id" => 3
            ],
            [
                "name" => "Confirmar",
                "parameter_type_id" => 3
            ],
            [
                "name" => "Reagendar",
                "parameter_type_id" => 3
            ],
            [
                "name" => "Información",
                "parameter_type_id" => 3
            ],
            [
                "name" => "No agendado",
                "parameter_type_id" => 3
            ]

        ];

        Parameter::insert($parameters);
    }
}
