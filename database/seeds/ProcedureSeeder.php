<?php

use App\Models\Procedure;
use Illuminate\Database\Seeder;

class ProcedureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        $procedures= 
        [
            [
                "name" => "CARDIOLOGIA",
                "speciality_id" =>	1,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CIRUGIA PEDIATRICA",
                "speciality_id" =>	2,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CX CABEZA Y CUELLO",
                "speciality_id" =>	3,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CX DE COLUMNA",
                "speciality_id" =>	4,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "GINECOLOGIA",
                "speciality_id" =>	5,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HEMATOLOGIA",
                "speciality_id" =>	6,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA Y TRAUMA",
                "speciality_id" =>	7,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "OTORRINOLARINGOLOGIA",
                "speciality_id" =>	8,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "UROLOGIA",
                "speciality_id" =>	9,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CONTROL CIRUGIA	",
                "speciality_id" =>10,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CONSULTA ANESTESIA	",
                "speciality_id" =>11,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ESTRÉS EJERCICIO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ESTRÉS FARMACOLOGICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO MEDIO CONTRASTE CORTOCIRC	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA STRAIN	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSESOFÁGICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSTORACICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ELECTROCARDIOGRAMA	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HOLTER ARTERIAL 24 HORAS	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HOLTER CARDIACO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PRUEBA DE ESFUERZO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "COLONOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ENDOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "POLIPECTOMIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "VIDEO COLONOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "VIDEO ENDOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "AMNIOCENTESIS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CONSULTA NEONATOLOGIA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPLER DE ARTERIAS UTERINAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPLER PLACENTARIO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER DE ARTERIAS UTERINAS MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER FETAL MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER OBSTETRICO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER OBSTETRICO MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER PLACENTARIO MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO DE DETALLE MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-14 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-15 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-16 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-17 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-18 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-19 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-20 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-21 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-22 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-23 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO PÉLVICA TRANSVAGINAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 4D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 5D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 6D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 7D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 8D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 9D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 10D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 11D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 12D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFíA OBSTÉTRICA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA PÉLVICA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HISTEROSONOGRAFíA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MONITOREO FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MONITOREO FETAL STRESS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "NEUROSONOGRAFIA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PERFIL BIOFÍSICO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PERFIL BIOFÍSICO MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "TRANSFUSIÓN INTRAUTERINA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "BACAF O CITOPUNCION	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "BIOPSIA DE MAMA ESTEROTAXIA	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "BIOPSIA SUROS	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "BIOPSIA TRUCUT	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DRENAJE DE SEROMA	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA SENO	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MAMOGRAFÍA BILATERAL	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MAMOGRAFÍA CON TOMOSITESIS	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MAMOGRAFÍA UNILATERAL	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ARTROGRAFÍA ARTICULAR	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DENSITOMETRÍA OSEA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DENSITOMETRÍA PEDIATRICA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER TEJIDOS BLANDOS	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ART CODO	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ART MANO Y DEDOS	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ART. CODO BILATERAL	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MORFOMETRÍA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CONSULTA ALTO RIESGO OBSTÉTRICO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER ARTERIAS UTERINAS	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER PLACENTARIO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO DE DETALLE MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA 11-14 SEMANAS	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO OBSTÉTRICA MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO PÉLVICA TRANSVAGINAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 4D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 5D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA 3D Y 6D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA OBSTÉTRICA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA PELVICA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HISTEROSONOGRAFÍA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MONITOREO FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PERFIL BIOFÍSICO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PERFIL BIOFÍSICO MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "BIOPSIA TRUCUT	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CITOPUNCIÓN	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "COLPOSCOPÍA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA ABDOMEN SUPERIOR	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL TOTAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE SENO	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE TIROIDES	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA HEPATOBILIAR	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA PÉLVICA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA TRASVAGINAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HEMATO ONCOLOGÍA PRIMERA VEZ	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HEMATOLOGÍA- ONCOLOGIA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MAMOGRAFÍA BILATERAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MAMOGRAFÍA UNILATERAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MARCACIÓN CON ARPÓN	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "MARCACION CON CLIP	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "VULVOSCOPIA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CURACIÓN DE HERIDAS	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "TERAPIA FISICA	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CIRUGÍA",
                "speciality_id" =>	20,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ANESTESIOLOGÍA",
                "speciality_id" =>	21,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA TRAUMA",
                "speciality_id" =>	22,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA HOMBRO",
                "speciality_id" =>	24,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA PIE",
                "speciality_id" =>	25,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ORTOPEDIA COLUMNA",
                "speciality_id" =>	26,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "VIAS DIGESTIVAS ALTAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "TRÁNSITO INTESTINAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CISTOGRAFÍA MICCIONAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HISTEROSALPINGOGRAFÍA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HISTEROSONOGRAFÍA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "COLON ENEMA DOBLE CONTRASTE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER PÉLVICO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER RENAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER CAROTIDA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER VENOSO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DOPPLER ARTERIAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA PELVICA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA HEPATOBILIAR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL TOTAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL SUPERIOR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA PELVICA T.V",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA RENAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE VIAS URINARIAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE TIROIDES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE PARED ABDOMINAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE TORAX",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA DE PILORO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA CEREBRAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "OTORRINOLARINGOLOGÍA",
                "speciality_id" =>	28,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CIRUGÍA MAXILOFACIAL",
                "speciality_id" =>	29,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ENDOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "COLONOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RECTOSIGMOENDOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOGRAFÍA ARTICULAR DE HOMBRO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HOLTER CARDIACO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "PRUEBA DE ESFUERZO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "TERAPIA FÍSICA",
                "speciality_id" =>	32,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "DERMATOLOGÍA",
                "speciality_id" =>	33,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA FEMUR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA HOMBRO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA PIERNA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CADERAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CARA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA ARCO-CIGOMATICO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA HUESOS NASALES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA SILLA TURCA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA MAXILAR INFERIOR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA ORBITA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA SENOS PARANASALES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CRANEO SIMPLE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CAVUM FARINGEO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA COLUMNA CERVICAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA SACRO-COXIS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA TORAX AP. LATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA REJA COSTAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA ESTERNÓN",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA ABDOMEN SIMPLE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA RODILLA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA BRAZO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CALCANEO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "EDAD ÓSEA (CARPOGRAMA)",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA PIE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CLAVICULA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA ANTEBRAZO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA PUÑO (MUÑECA)",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA MANO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA DEDO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA MALAR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA DE OMOPLATO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA DE PEÑASCOS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "NEUROCIRUGÍA",
                "speciality_id" =>	34,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "COLONOSCOPIA MAS POLIPECTOMÍA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMII",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMSS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ESTRÉS EJERCICIO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ESTRÉS FARMACOLÓGICO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "HOLTER TENSIÓN ARTERIAL",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECOCARDIOGRAMA PEDIÁTRICO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CIRUGÍA PLÁSTICA",
                "speciality_id" =>	35,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "GINECO OBSTETRICIA",
                "speciality_id" =>	36,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ENDOCRINOLOGIA PEDIÁTRICA",
                "speciality_id" =>	37,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ARTICULAR HOMBRO UNILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ARTICULAR HOMBRO BILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ART. RODILLA UNILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "ECO ART. RODILLA BILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "INFECTOLOGÍA PEDIÁTRICA",
                "speciality_id" =>	38,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "CONTROL POSTQUIRÚRGICO",
                "speciality_id" =>	20,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RADIOGRAFÍA CADERA PEDIÁTRICA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ],
            [
                "name" => "RX. DE TOBILLO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null,
                'created_at' => date("Y-m-d h:i:s"),
                'updated_at' => date("Y-m-d h:i:s")

            ]

        ];

        Procedure::insert($procedures);
    }
}
