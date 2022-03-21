<?php

use App\Models\SpecialityService;
use Illuminate\Database\Seeder;

class SpecialityServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $specialities=[
            [ //1
                'name' => 'CARDIOLOGÍA',
                'campaign_id' => 1,
                'template_id' => 3,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],             
            [ //2
                'name' => 'CIRUGIA PEDIATRICA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [ //3
                'name' => 'CX CABEZA Y CUELLO',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
          
            [ //4
                'name' => 'CX DE COLUMNA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [ //5
                'name' => 'GINECOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [  //6
                'name' => 'HEMATOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [  //7
                'name' => 'ORTOPEDIA Y TRAUMA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [  //8
                'name' => 'OTORRINOLARINGOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [  //9
                'name' => 'UROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
            [  //10
                'name' => 'CIRUGIA',
                'campaign_id' => 1,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],            
       
            [  //11
                'name' => 'COUNTRY ANESTESIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 10,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //12
                'name' => 'COUNTRY CARDIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 3,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //13
                'name' => 'COUNTRY GASTROENTEROLOGIA',
                'campaign_id' => 1,
                'template_id' => 11,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //14
                'name' => 'COUNTRY MATERNOFETAL',
                'campaign_id' => 1,
                'template_id' => 5,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //15
                'name' => 'COUNTRY ONCOLOGIA',
                'campaign_id' => 1,
                'template_id' => 2,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //16
                'name' => 'COUNTRY RADIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 4,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //17
                'name' => 'MATERNO FETAL OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 14,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //18
                'name' => 'ONCOLOGIA OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 15,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //19
                'name' => 'SOAT CLINICA HERIDAS',
                'campaign_id' => 1,
                'template_id' => 7,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],


            [  //20
                'name' => 'CIRUGÍA GENERAL',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //21
                'name' => 'ANESTESIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 16,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //22
                'name' => 'ORTOPEDIA TRAUMA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //23
                'name' => 'ORTOPEDIA TRAUMA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //24
                'name' => 'ORTOPEDIA RODILLA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //25
                'name' => 'ORTOPEDIA PIE',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //26
                'name' => 'ORTOPEDIA COLUMNA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //27
                'name' => 'RADIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //28
                'name' => 'OTORRINOLARINGOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //29
                'name' => 'CIRUGIA MAXILOFACIAL',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //30
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //31
                'name' => 'CARDIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //32
                'name' => 'FISIOTERAPIA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //33
                'name' => 'DERMATOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //34
                'name' => 'NEUROCIRUGíA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            /*[
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],*/
            [  //35
                'name' => 'CIRUGÍA PLÁSTICA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //36
                'name' => 'GINECOLOGÍA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //37
                'name' => 'ENDOCRINOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [  //38
                'name' => 'INFECTOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 6,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ]
                       


        ];

        SpecialityService::insert($specialities);
    }
}
