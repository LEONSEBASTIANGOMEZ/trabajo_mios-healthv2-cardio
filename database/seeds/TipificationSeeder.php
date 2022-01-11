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
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Solicitada Fecha Indicada por Paciente',
                'action'=> 15,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Cita disponible',
                'action'=> 15,
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Motivos personales',
                'action'=> 16,
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Motivos Costos',
                'action'=> 16,
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'Motivo Mejor Oportunidad',
                'action'=> 16,
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'No cumple requisitos administrativos',
                'action'=> 16,
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'No cumple Requisitos Clínicos',
                'action'=> 16,
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'Por Personal Clínico',
                'action'=> 16,
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'Por personal Medico',
                'action'=> 16,
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'Por infraestructura',
                'action'=> 16,
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'Motivos Personales',
                'action'=> 18,
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'Motivos Costos',
                'action'=> 18,
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'Motivo Mejor Oportunidad',
                'action'=> 18,
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'No cumple Requisitos Administrativos',
                'action'=> 18,
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'No cumple Requisitos Clínicos',
                'action'=> 18,
            ),
            16 => 
            array (
                'id' => 17,
                'name' => 'Personal Medico',
                'action'=> 18,
            ),
            17 => 
            array (
                'id' => 18,
                'name' => 'Infraestructura',
                'action'=> 18,
            ),
            18 => 
            array (
                'id' => 19,
                'name' => 'No agendo Mejor Oportunidad',
                'action'=> 20,
            ),
            19 => 
            array (
                'id' => 20,
                'name' => 'No agendo No hay agenda Habilitada',
                'action'=> 20,
            ),
            20 => 
            array (
                'id' => 21,
                'name' => 'No agendo Daño o Mantenimiento de Equipos',
                'action'=> 20,
            ),
            21 => 
            array (
                'id' => 22,
                'name' => 'No agendo Disponibilidad de Medico Elegido',
                'action'=> 20,
            ),
            22 => 
            array (
                'id' => 23,
                'name' => 'No agendo No Cumple Requisitos administrativos',
                'action'=> 20,
            ),
            23 => 
            array (
                'id' => 24,
                'name' => 'No agendo No Cumple Requisitos Clínicos',
                'action'=> 20,
            ),
            24 => 
            array (
                'id' => 25,
                'name' => 'Confirmacion',
                'action'=> 17,
            )
            ));
    }

}
