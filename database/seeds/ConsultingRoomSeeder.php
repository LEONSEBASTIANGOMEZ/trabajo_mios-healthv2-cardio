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
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")                
            ],
            [
                'name' => 'Consultorio 2',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")
            ],
            [
                'name' => 'Consultorio 3',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
         
            [
                'name' => 'Consultorio 619',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio Especialistas',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio Especialistas (EX)',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio Especialistas (EX2)',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'ECO 1 Centro de diagnóstico',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'ECO 1 Clínica',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Enfermería',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Hemato-onco MB',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 0',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 2',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 3',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 4',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 5',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],

            [
                'name' => 'Office Park Consultorio 6',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Office Park Consultorio 8',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Osteodensitometría',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 1',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 2',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 3',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 4 Mamografía',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 5 Mamografía',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 6 Mamografía',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Cardiología',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Colposcopias',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Curación Heridas',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala de Fluoroscopia',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Electrocardiogramas',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Inst. monitores',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Mamografia',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala monitor cardiaco',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Neonatologia',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala pre pruebas de esfuerzo',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Terapia física',
                'campaign_id' => 1,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Cirugía plástica',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 201',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 201 CLC',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 202 CLC',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 203 CLC',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 204 CLC',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 207',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 501-3 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 504 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 504 -OP-122',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 507-4 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 510-1 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 510-2 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 510-3 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Consultorio 511 -2 OP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Ecocardiograma pediátrico',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'OrtoDHP',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'OrtoNFR',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Radiología',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 1',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 2',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 2 Cardiología',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala 3 Cardiología',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Cardiología',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Sala Rx.',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                'name' => 'Terapia Física Sala 2',
                'campaign_id' => 2,
                'address' => 'Calle 1234',
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ]
        ];

        ConsultingRoom::insert($consultings);
    }
}
