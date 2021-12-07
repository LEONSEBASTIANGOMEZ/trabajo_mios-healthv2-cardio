<?php

use App\Models\Template;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       //'data' => '{"name": "Oncología"}'
        $templates= [
            [
                'name' => 'Clínica Country - Oncología',
                'data' => 
                '{"sections":[{"name_section":"Gestión","fields":[{"id":201,"type":"options","key":"entity","controlType":"dropdown","label":"Entidad M.P","value":"","required":true,"canAdd":false,"options":[{"id":1,"name":"null"}],"minLength":1,"maxLength":1000,"inReport":false,"preloaded":false,"isSon":false,"dependencies":[],"disabled":false,"cols":1,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":202,"type":"options","key":"first_time","controlType":"dropdown","label":"Primera Vez","value":"","required":true,"canAdd":false,"options":[{"id":1,"name":"Si"},{"id":1,"name":"No"}],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":1,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":203,"type":"text","key":"father_name","controlType":"textbox","label":"Nombre del padre","value":"","required":true,"canAdd":false,"options":[],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":2,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":204,"type":"text","key":"mother_name","controlType":"textbox","label":"Nombre de la madre","value":"","required":true,"canAdd":false,"options":[],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":2,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":205,"type":"text","key":"observations","controlType":"textarea","label":"Observaciones","value":"","required":true,"canAdd":false,"options":[],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":2,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":206,"type":"options","key":"wait_list","controlType":"dropdown","label":"Lista de espera","value":"","required":true,"canAdd":false,"options":[{"id":1,"name":"Si"},{"id":1,"name":"No"}],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":1,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]},{"id":209,"type":"number","key":"phone_number_service","controlType":"textbox","label":"Número telefónico","value":"","required":true,"canAdd":false,"options":[],"minLength":1,"maxLength":1000,"inReport":false,"isSon":false,"preloaded":false,"dependencies":[],"disabled":false,"cols":1,"editRoles":["admin","agente"],"seeRoles":["admin","agente"]}],"type_section":1,"collapse":true,"duplicar":false}]}'
            ]                      

        ];

        Template::insert($templates);


        //apiServer:  "drop"

        /*{
            "id": 119,
            "type": "options",
            "key": "sites",
            "controlType": "dropdown-request",
            "apiServe": "health",
            "label": "Lugar de Trabajo",
            "disabled": false,
            "required": true,
            "canAdd": false,
            "options": [
            {
            "id": null,
            "name": null
            }
            ],
            "minLength": 1,
            "maxLength": 1000,
            "inReport": true,
            "preloaded": false,
            "isFather": false,
            "dependencies": [],
            "cols": 1,
            "editRoles": [
            "solicitante",
            "responsable_bpms"
            ],
            "seeRoles": [
            "solicitante",
            "responsable_bpms"
            ]
            },*/
    }
}
