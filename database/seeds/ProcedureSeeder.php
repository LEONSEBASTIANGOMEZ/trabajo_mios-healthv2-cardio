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
                "data" => null
            ],
            [
                "name" => "CIRUGIA PEDIATRICA",
                "speciality_id" =>	2,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CX CABEZA Y CUELLO",
                "speciality_id" =>	3,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CX DE COLUMNA",
                "speciality_id" =>	4,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "GINECOLOGIA",
                "speciality_id" =>	5,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HEMATOLOGIA",
                "speciality_id" =>	6,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA Y TRAUMA",
                "speciality_id" =>	7,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "OTORRINOLARINGOLOGIA",
                "speciality_id" =>	8,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "UROLOGIA",
                "speciality_id" =>	9,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CONTROL CIRUGIA	",
                "speciality_id" =>10,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CONSULTA ANESTESIA	",
                "speciality_id" =>11,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS EJERCICIO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS FARMACOLOGICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO MEDIO CONTRASTE CORTOCIRC	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA STRAIN	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSESOFÁGICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSTORACICO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ELECTROCARDIOGRAMA	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HOLTER ARTERIAL 24 HORAS	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HOLTER CARDIACO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PRUEBA DE ESFUERZO	",
                "speciality_id" =>12,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "COLONOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ENDOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "POLIPECTOMIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "VIDEO COLONOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "VIDEO ENDOSCOPIA	",
                "speciality_id" =>13,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "AMNIOCENTESIS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CONSULTA NEONATOLOGIA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPLER DE ARTERIAS UTERINAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPLER PLACENTARIO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER DE ARTERIAS UTERINAS MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER FETAL MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER OBSTETRICO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER OBSTETRICO MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER PLACENTARIO MULTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO DE DETALLE MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-14 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-15 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-16 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-17 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-18 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-19 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-20 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-21 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-22 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-23 SEMANAS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO PÉLVICA TRANSVAGINAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 4D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 5D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 6D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 7D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 8D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 9D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 10D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 11D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 12D	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFíA OBSTÉTRICA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA PÉLVICA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HISTEROSONOGRAFíA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MONITOREO FETAL	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MONITOREO FETAL STRESS	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "NEUROSONOGRAFIA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFÍSICO	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFÍSICO MÚLTIPLE	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "TRANSFUSIÓN INTRAUTERINA	",
                "speciality_id" =>14,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "BACAF O CITOPUNCION	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "BIOPSIA DE MAMA ESTEROTAXIA	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "BIOPSIA SUROS	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "BIOPSIA TRUCUT	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DRENAJE DE SEROMA	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA SENO	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFÍA BILATERAL	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFÍA CON TOMOSITESIS	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFÍA UNILATERAL	",
                "speciality_id" =>15,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ARTROGRAFÍA ARTICULAR	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DENSITOMETRÍA OSEA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DENSITOMETRÍA PEDIATRICA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER TEJIDOS BLANDOS	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ART CODO	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ART MANO Y DEDOS	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ART. CODO BILATERAL	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MORFOMETRÍA	",
                "speciality_id" =>16,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CONSULTA ALTO RIESGO OBSTÉTRICO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER ARTERIAS UTERINAS	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER PLACENTARIO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO DE DETALLE MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA 11-14 SEMANAS	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO OBSTÉTRICA MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO PÉLVICA TRANSVAGINAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 4D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 5D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA 3D Y 6D	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE DETALLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA OBSTÉTRICA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA PELVICA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HISTEROSONOGRAFÍA	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MONITOREO FETAL	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFÍSICO	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFÍSICO MÚLTIPLE	",
                "speciality_id" =>17,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "BIOPSIA TRUCUT	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CITOPUNCIÓN	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "COLPOSCOPÍA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA ABDOMEN SUPERIOR	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL TOTAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE SENO	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE TIROIDES	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA HEPATOBILIAR	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA PÉLVICA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA TRASVAGINAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HEMATO ONCOLOGÍA PRIMERA VEZ	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HEMATOLOGÍA- ONCOLOGIA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFÍA BILATERAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFÍA UNILATERAL	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MARCACIÓN CON ARPÓN	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "MARCACION CON CLIP	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "VULVOSCOPIA	",
                "speciality_id" =>18,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CURACIÓN DE HERIDAS	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "TERAPIA FISICA	",
                "speciality_id" =>19,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CIRUGÍA",
                "speciality_id" =>	20,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ANESTESIOLOGÍA",
                "speciality_id" =>	21,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA TRAUMA",
                "speciality_id" =>	22,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA HOMBRO",
                "speciality_id" =>	24,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA PIE",
                "speciality_id" =>	25,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA COLUMNA",
                "speciality_id" =>	26,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "VIAS DIGESTIVAS ALTAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "TRÁNSITO INTESTINAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CISTOGRAFÍA MICCIONAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HISTEROSALPINGOGRAFÍA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HISTEROSONOGRAFÍA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "COLON ENEMA DOBLE CONTRASTE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER PÉLVICO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER RENAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER CAROTIDA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER VENOSO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DOPPLER ARTERIAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA PELVICA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA HEPATOBILIAR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL TOTAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA ABDOMINAL SUPERIOR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA PELVICA T.V",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA RENAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE VIAS URINARIAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE TIROIDES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE PARED ABDOMINAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE TORAX",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA DE PILORO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA CEREBRAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "OTORRINOLARINGOLOGÍA",
                "speciality_id" =>	28,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CIRUGÍA MAXILOFACIAL",
                "speciality_id" =>	29,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ENDOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "COLONOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RECTOSIGMOENDOSCOPIA",
                "speciality_id" =>	30,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOGRAFÍA ARTICULAR DE HOMBRO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HOLTER CARDIACO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "PRUEBA DE ESFUERZO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "TERAPIA FÍSICA",
                "speciality_id" =>	32,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "DERMATOLOGÍA",
                "speciality_id" =>	33,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA FEMUR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA HOMBRO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA PIERNA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CADERAS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CARA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA ARCO-CIGOMATICO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA HUESOS NASALES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA SILLA TURCA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA MAXILAR INFERIOR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA ORBITA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA SENOS PARANASALES",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CRANEO SIMPLE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CAVUM FARINGEO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA COLUMNA CERVICAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA SACRO-COXIS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA TORAX AP. LATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA REJA COSTAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA ESTERNÓN",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA ABDOMEN SIMPLE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA RODILLA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA BRAZO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CALCANEO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "EDAD ÓSEA (CARPOGRAMA)",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA PIE",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CLAVICULA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA ANTEBRAZO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA PUÑO (MUÑECA)",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA MANO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA DEDO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA MALAR",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA DE OMOPLATO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA DE PEÑASCOS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "NEUROCIRUGÍA",
                "speciality_id" =>	34,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "COLONOSCOPIA MAS POLIPECTOMÍA",
                "speciality_id" =>	35,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMII",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMSS",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS EJERCICIO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS FARMACOLÓGICO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "HOLTER TENSIÓN ARTERIAL",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA PEDIÁTRICO",
                "speciality_id" =>	31,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CIRUGÁA PLÁSTICA",
                "speciality_id" =>	36,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "GINECO OBSTETRICIA",
                "speciality_id" =>	37,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ENDOCRINOLOGIA PEDIÁTRICA",
                "speciality_id" =>	38,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ARTICULAR HOMBRO UNILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ARTICULAR HOMBRO BILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ART. RODILLA UNILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "ECO ART. RODILLA BILATERAL",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "INFECTOLOGÍA PEDIÁTRICA",
                "speciality_id" =>	39,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "CONTROL POSTQUIRÚRGICO",
                "speciality_id" =>	20,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFÍA CADERA PEDIÁTRICA",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ],
            [
                "name" => "RX. DE TOBILLO",
                "speciality_id" =>	27,
                "duration" => 30,
                "data" => null
            ]

        ];

        Procedure::insert($procedures);
    }
}
