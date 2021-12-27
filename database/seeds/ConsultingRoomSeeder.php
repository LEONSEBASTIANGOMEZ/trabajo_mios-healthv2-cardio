<?php

use App\Models\ConsultingRoom;
use Illuminate\Database\Seeder;

class ConsultingRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        $consultings =  [
            [
                'name' => 'Consultorio 1',
                'campaign_id' => 1,
                'address' => ''
                
            ],
            [
                'name' => 'Consultorio 2',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 3',
                'campaign_id' => 1,
                'address' => ''
            ],
         
            [
                'name' => 'Consultorio 619',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Consultorio Especialistas',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Consultorio Especialistas (EX)',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Consultorio Especialistas (EX2)',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'ECO 1 Centro de diagnóstico',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'ECO 1 Clínica',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Enfermería',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Hemato-onco MB',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 0',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 2',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 3',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 4',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 5',
                'campaign_id' => 1,
                'address' => ''
            ],

            [
                'name' => 'Office Park Consultorio 6',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Office Park Consultorio 8',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Osteodensitometría',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 1',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 2',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 3',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 4 Mamografía',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 5 Mamografía',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala 6 Mamografía',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Cardiología',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Colposcopias',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Curación Heridas',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala de Fluoroscopia',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Electrocardiogramas',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Inst. monitores',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Mamografia',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala monitor cardiaco',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala Neonatologia',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Sala pre pruebas de esfuerzo',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Terapia física',
                'campaign_id' => 1,
                'address' => ''
            ],
            [
                'name' => 'Cirugía plástica',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 201',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 201 CLC',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 202 CLC',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 203 CLC',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 204 CLC',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 207',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 501-3 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 504 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 504 -OP-122',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 507-4 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 510-1 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 510-2 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 510-3 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Consultorio 511 -2 OP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Ecocardiograma pediátrico',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'OrtoDHP',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'OrtoNFR',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Radiología',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala 1',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala 2',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala 2 Cardiología',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala 3 Cardiología',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala Cardiología',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Sala Rx.',
                'campaign_id' => 2,
                'address' => ''
            ],
            [
                'name' => 'Terapia Física Sala 2',
                'campaign_id' => 2,
                'address' => ''
            ]
        ];

        ConsultingRoom::insert($consultings);
    }
}
