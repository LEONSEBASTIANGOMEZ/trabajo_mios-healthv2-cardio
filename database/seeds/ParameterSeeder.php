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
        $parameters =
            [
                [
                    "name" => "Cédula de ciudadanía",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")


                ],

                [
                    "name" => "Cedula Extranjera",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Pasaporte",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Tarjeta de indentidad",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Registro Civil",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Adulto sin Identificar",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Menor sin indentificar",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Número único",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Pasaporte adulto",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Permiso especial de permanencia",
                    "parameter_type_id" => 1,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Sin agendar",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Agendado",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Confirmado",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Cancelada",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Agendar",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Cancelar",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Confirmar",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Reagendar",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Información",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "No agendado",
                    "parameter_type_id" => 3,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],

                [
                    "name" => "ALLIANZ MEDICAL GOLD",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "ALLIANZ MEDICAL PLUS",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "BAVARIA",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA DIAMANTE ELITE",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA DIAMANTE SUPERIOR",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA HUMANA",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA OCEANO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA ZAFIRO ELITE",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA ZAFIRO ELITE SUPERIOR",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLMEDICA ZAFIRO EXCLUSIVO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLPATRIA FESALUD",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLPATRIA ORIGINAL",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COLSANITAS",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COMPENSAR PLAN COMPLEMENTARIO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COOMEVA INTERNACIONAL",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COOMEVA ORO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "COOMEVA PLATA JOVEN",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "ECOPETROL",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "HDI(GENERAL)",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "LIBERTY SEGUROS",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS CAFE EXCELSO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS CAFE EXPRESS",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS CELESTE",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS CEREZA EXCELSO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS INDIGO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS PERGAMINO EXCELSO",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS SELECTO JOVEN",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "MEDPLUS TURQUESA",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "METLIFE",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "PANAMERICANA LIFE",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "PARTICULAR",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "SEGUROS BOLIVAR",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "SURAMERICANA MP",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "SURAMERICANA POLIZA",
                    "parameter_type_id" => 4,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")

                ],
                [
                    "name" => "Médico ocupado con otra cita",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")
    
                ],
                [
                    "name" => "Cliente asistió",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")
    
                ],
                [
                    "name" => "Cliente no asistió",
                    "parameter_type_id" => 2,
                    'created_at' => date("Y-m-d h:i:s"),
                    'updated_at' => date("Y-m-d h:i:s")
    
                ],                    
            ];

        Parameter::insert($parameters);
    }
}
