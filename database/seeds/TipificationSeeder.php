<?php

use Illuminate\Database\Seeder;

class TipificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \DB::table('tipifications')->delete();
        
        \DB::table('tipifications')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Oportuna No Mayor a 48 Horas',
                'action'=> 15,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Solicitada Fecha Indicada por Paciente',
                'action'=> 15,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Cita disponible',
                'action'=> 15,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Motivos personales',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Motivos Costos',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Motivo Mejor Oportunidad',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'No cumple requisitos administrativos',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'No cumple Requisitos Clínicos',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'Por Personal Clínico',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'Por personal Medico',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Por infraestructura',
                'action'=> 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Motivos Personales',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'Motivos Costos',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Motivo Mejor Oportunidad',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'No cumple Requisitos Administrativos',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'No cumple Requisitos Clínicos',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            16 => 
            array (
                'id' => 17,
                'name' => 'Personal Medico',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            17 => 
            array (
                'id' => 18,
                'name' => 'Infraestructura',
                'action'=> 18,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            18 => 
            array (
                'id' => 19,
                'name' => 'No agendo Mejor Oportunidad',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            19 => 
            array (
                'id' => 20,
                'name' => 'No agendo No hay agenda Habilitada',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            20 => 
            array (
                'id' => 21,
                'name' => 'No agendo Daño o Mantenimiento de Equipos',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            21 => 
            array (
                'id' => 22,
                'name' => 'No agendo Disponibilidad de Medico Elegido',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            22 => 
            array (
                'id' => 23,
                'name' => 'No agendo No Cumple Requisitos administrativos',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            23 => 
            array (
                'id' => 24,
                'name' => 'No agendo No Cumple Requisitos Clínicos',
                'action'=> 20,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ),
            24 => 
            array (
                'id' => 25,
                'name' => 'Confirmacion',
                'action'=> 17,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            )
            ));
    }

}
