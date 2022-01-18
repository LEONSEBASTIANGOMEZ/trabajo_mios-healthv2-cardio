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
            ],

            [
                "name" => "ALLIANZ MEDICAL GOLD",
                "parameter_type_id" => 4
            ],
            [
                "name" => "ALLIANZ MEDICAL PLUS",
                "parameter_type_id" => 4
            ],
            [
                "name" => "BAVARIA",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA DIAMANTE ELITE",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA DIAMANTE SUPERIOR",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA HUMANA",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA OCEANO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA ZAFIRO ELITE",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA ZAFIRO ELITE SUPERIOR",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLMEDICA ZAFIRO EXCLUSIVO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLPATRIA FESALUD",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLPATRIA ORIGINAL",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COLSANITAS",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COMPENSAR PLAN COMPLEMENTARIO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COOMEVA INTERNACIONAL",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COOMEVA ORO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "COOMEVA PLATA JOVEN",
                "parameter_type_id" => 4
            ],
            [
                "name" => "ECOPETROL",
                "parameter_type_id" => 4
            ],
            [
                "name" => "HDI(GENERAL)",
                "parameter_type_id" => 4
            ],
            [
                "name" => "LIBERTY SEGUROS",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS CAFE EXCELSO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS CAFE EXPRESS",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS CELESTE",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS CEREZA EXCELSO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS INDIGO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS PERGAMINO EXCELSO",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS SELECTO JOVEN",
                "parameter_type_id" => 4
            ],
            [
                "name" => "MEDPLUS TURQUESA",
                "parameter_type_id" => 4
            ],
            [
                "name" => "METLIFE",
                "parameter_type_id" => 4
            ],
            [
                "name" => "PANAMERICANA LIFE",
                "parameter_type_id" => 4
            ],
            [
                "name" => "PARTICULAR",
                "parameter_type_id" => 4
            ],
            [
                "name" => "SEGUROS BOLIVAR",
                "parameter_type_id" => 4
            ],
            [
                "name" => "SURAMERICANA MP",
                "parameter_type_id" => 4
            ],
            [
                "name" => "SURAMERICANA POLIZA",
                "parameter_type_id" => 4
            ],


        ];

        Parameter::insert($parameters);
    }
}
