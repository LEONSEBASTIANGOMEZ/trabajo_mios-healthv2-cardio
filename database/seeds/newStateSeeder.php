<?php

use Illuminate\Database\Seeder;
use App\Models\Parameter;

class newStateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Parameter::create([
            "name" => "Cancelada y Bloqueada",
            "parameter_type_id" => 2
        ]);
        Parameter::create([
            "name" => "Reagendado y bloqueado",
            "parameter_type_id" => 2
        ]);

    }
}
