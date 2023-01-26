<?php

use Illuminate\Database\Seeder;
use App\Models\Parameter;
use App\Models\ParameterType;

class NewParamsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $newParameterType = ParameterType::create([
            "name" => "Solicitudes",
            'created_at' => date("Y-m-d h:i:s"),
            'updated_at' => date("Y-m-d h:i:s")

        ]);

        Parameter::create( [
            "name" => "Creado",
            "parameter_type_id" => $newParameterType->id,
            'created_at' => date("Y-m-d h:i:s"),
            'updated_at' => date("Y-m-d h:i:s")
        ]);
        Parameter::create( [
            "name" => "Finalizado",
            "parameter_type_id" => $newParameterType->id,
            'created_at' => date("Y-m-d h:i:s"),
            'updated_at' => date("Y-m-d h:i:s")
        ]);
    }
}
