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
       
        $templates= [
            [
                "name" => "Clínica Country - Oncología",
                "data" => 
                '{
                  "name": "Oncología",
                  "filters" :
                  [
                    {
                      "id": 102,
                      "type": "number",
                      "key": "id_number",
                      "controlType": "textbox",
                      "label": "Número de documento",
                      "value": "",
                      "required": true,
                      "canAdd": false,
                      "options":[],
                      "minLength": 1,
                      "maxLength": 10000,
                      "inReport": false,
                      "preloaded": false,
                      "isFather": false,
                      "dependencies":[],
                      "disabled":false,
                      "cols":1,
                      "editRoles": ["admin","agente"],
                      "seeRoles": ["admin","agente"]
                    }
                  ],
                  "sections":
                  [
                    {
                      "name_section":"Datos del cliente",
                      "fields": 
                      [
                        {
                          "id": 101,
                          "type": "options",
                          "key": "companies",
                          "controlType": "dropdown",
                          "label": "Tipo de documento",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[{"id":1,"name":"Cédula de ciudadania"}],
                          "minLength": 1,
                          "maxLength": 1000,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 102,
                          "type": "number",
                          "key": "id_number",
                          "controlType": "textbox",
                          "label": "Número de documento ",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 10000,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 105,
                          "type": "date",
                          "key": "birth_date",
                          "controlType": "datepicker",
                          "label": "Fecha de nacimiento",
                          "value": "",
                          "disabled": false,
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength":1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "cols":1,
                          "editRoles":["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 103,
                          "type": "text",
                          "key": "names",
                          "controlType": "textbox",
                          "label": "Nombres del paciente",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 10000,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":2,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 104,
                          "type": "text",
                          "key": "names",
                          "controlType": "textbox",
                          "label": "Apellidos del paciente",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 10000,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":2,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },             
                        {
                          "id": 106,
                          "type": "number",
                          "key": "age",
                          "controlType": "textbox",
                          "label": "Edad",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 107,
                          "type": "options",
                          "key": "gender",
                          "controlType": "dropdown",
                          "label": "Sexo",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[{"id":1,"name":"Femenino"}, {"id":1,"name":" Masculino"}],
                          "minLength": 1,
                          "maxLength": 1000,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 108,
                          "type": "email",
                          "key": "email",
                          "controlType": "textbox",
                          "label": "Correo",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":2,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 109,
                          "type": "number",
                          "key": "mobile_phone",
                          "controlType": "textbox",
                          "label": "Teléfono celular ",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 110,
                          "type": "number",
                          "key": "mobile_phone2",
                          "controlType": "textbox",
                          "label": "Teléfono celular 2",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        },
                        {
                          "id": 111,
                          "type": "number",
                          "key": "home_phone",
                          "controlType": "textbox",
                          "label": "Teléfono fijo",
                          "value": "",
                          "required": true,
                          "canAdd": false,
                          "options":[],
                          "minLength": 1,
                          "maxLength": 100,
                          "inReport": false,
                          "preloaded": false,
                          "isFather": false,
                          "dependencies":[],
                          "disabled":false,
                          "cols":1,
                          "editRoles": ["admin","agente"],
                          "seeRoles": ["admin","agente"]
                        }
                      ],
                      "type_section": 1,
                      "collapse": false,
                      "duplicar": false
                    }
                  ]
                }'
  

            ]                      

        ];

        Template::insert($templates);
    }
}
