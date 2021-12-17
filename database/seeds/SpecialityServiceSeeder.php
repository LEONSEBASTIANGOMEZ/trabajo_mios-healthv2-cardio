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
                'template_id' => 3
            ],             
            [ //2
                'name' => 'CIRUGIA PEDIATRICA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [ //3
                'name' => 'CX CABEZA Y CUELLO',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
          
            [ //4
                'name' => 'CX DE COLUMNA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [ //5
                'name' => 'GINECOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //6
                'name' => 'HEMATOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //7
                'name' => 'ORTOPEDIA Y TRAUMA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //8
                'name' => 'OTORRINOLARINGOLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //9
                'name' => 'UROLOGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
            [  //10
                'name' => 'CIRUGIA',
                'campaign_id' => 1,
                'template_id' => 1
            ],            
       
            [  //11
                'name' => 'COUNTRY ANESTESIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 10
            ],
            [  //12
                'name' => 'COUNTRY CARDIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 3
            ],
            [  //13
                'name' => 'COUNTRY GASTROENTEROLOGIA',
                'campaign_id' => 1,
                'template_id' => 11
            ],
            [  //14
                'name' => 'COUNTRY MATERNOFETAL',
                'campaign_id' => 1,
                'template_id' => 5
            ],
            [  //15
                'name' => 'COUNTRY ONCOLOGIA',
                'campaign_id' => 1,
                'template_id' => 2
            ],
            [  //16
                'name' => 'COUNTRY RADIOLOGIA',
                'campaign_id' => 1,
                'template_id' => 4
            ],
            [  //17
                'name' => 'MATERNO FETAL OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 14
            ],
            [  //18
                'name' => 'ONCOLOGIA OFFICE PARK',
                'campaign_id' => 1,
                'template_id' => 15
            ],
            [  //19
                'name' => 'SOAT CLINICA HERIDAS',
                'campaign_id' => 1,
                'template_id' => 7
            ],


            [  //20
                'name' => 'CIRUGÍA GENERAL',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //21
                'name' => 'ANESTESIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //22
                'name' => 'ORTOPEDIA TRAUMA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //23
                'name' => 'ORTOPEDIA TRAUMA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //24
                'name' => 'ORTOPEDIA RODILLA Y HOMBRO',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //25
                'name' => 'ORTOPEDIA PIE',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //26
                'name' => 'ORTOPEDIA COLUMNA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //27
                'name' => 'RADIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //28
                'name' => 'OTORRINOLARINGOLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],
            [  //29
                'name' => 'CIRUGIA MAXILOFACIAL',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //30
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //31
                'name' => 'CARDIOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //32
                'name' => 'FISIOTERAPIA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //33
                'name' => 'DERMATOLOGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //34
                'name' => 'NEUROCIRUGíA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            /*[
                'name' => 'GASTROENTEROLOGíA',
                'campaign_id' => 2,
                'template_id' => 1
            ],*/
            [  //35
                'name' => 'CIRUGÍA PLÁSTICA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //36
                'name' => 'GINECOLOGÍA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //37
                'name' => 'ENDOCRINOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 6
            ],
            [  //38
                'name' => 'INFECTOLOGíA PEDIÁTRICA',
                'campaign_id' => 2,
                'template_id' => 6
            ]
                       


        ];

        SpecialityService::insert($specialities);
    }
}
