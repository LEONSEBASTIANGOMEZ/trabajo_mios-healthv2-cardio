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
        /*$procedures= 
        [
            [
                "name" => "Clínica Country - Oncología",
                "time_minutes" => 20,
                "data" => null
            ],
  
            [
                "name" => "AMNIOCENTESIS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ANESTESIOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ARTROGRAFIA ARTICULAR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "BACAF O CITOPUNCION",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "BIOPSIA DE MAMA ESTEROTAXIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "BIOPSIA SUROS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "BIOPSIA TRUCUT",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CARDIOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CIRUGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CIRUGIA MAXILOFACIAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CIRUGIA PEDIATRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CIRUGIA PLASTICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CISTOGRAFIA MICCIONAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CITOPUNCION",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "COLON ENEMA DOBLE CONTRASTE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "COLONOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "COLONOSCOPIA MAS POLIPECTOMIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "COLPOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CONSULTA ALTO RIESGO OBSTETRICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CONSULTA ANESTESIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CONSULTA NEONATOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CONTROL CIRUGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CONTROL POSTQUIRURGICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CURACION DE HERIDAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CX CABEZA Y CUELLO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "CX DE COLUMNA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DENSITOMETRIA OSEA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DENSITOMETRIA PEDIATRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DERMATOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPLER DE ARTERIAS UTERINAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPLER PLACENTARIO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER ARTERIAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER ARTERIAS UTERINAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER CAROTIDA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER DE ARTERIAS UTERINAS MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER FETAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER FETAL MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER OBSTETRICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER OBSTETRICO MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER PELVICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER PLACENTARIO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER PLACENTARIO MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER RENAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER TEJIDOS BLANDOS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DOPPLER VENOSO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "DRENAJE DE SEROMA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ART CODO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ART MANO Y DEDOS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ART. CODO BILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ART. RODILLA BILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ART. RODILLA UNILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ARTICULAR HOMBRO BILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ARTICULAR HOMBRO UNILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO DE DETALLE MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS EJERCICIO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO ESTRÉS FARMACOLOGICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO MEDIO CONTRASTE CORTOCIRC",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO OBSTETRICA 11-14 SEMANAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO OBSTETRICA MÃºLTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO PELVICA TRANSVAGINAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMII",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECO TEJIDOS BLANDOS MMSS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA FETAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA PEDIATRICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA STRAIN",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSESOFÁGICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOCARDIOGRAMA TRANSTORACICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA 3D Y 4D",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA ABDOMINAL SUPERIOR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA ABDOMINAL TOTAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA ARTICULAR DE HOMBRO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA CEREBRAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE DETALLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE PARED ABDOMINAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE PILORO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE SENO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE TIROIDES",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE TORAX",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA DE VIAS URINARIAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA HEPATOBILIAR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA OBSTETRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA PELVICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA PELVICA T.V",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA RENAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA SENO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ECOGRAFIA TRASVAGINAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "EDAD OSEA (CARPOGRAMA)",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ELECTROCARDIOGRAMA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ENDOCRINOLOGIA PEDIATRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ENDOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "GINECO OBSTETRICIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "GINECOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HEMATO ONCOLOGIA PRIMERA VEZ",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HEMATOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HEMATOLOGIA- ONCOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HISTEROSALPINGOGRAFIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HISTEROSONOGRAFIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HISTEROSONOGRAFIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HOLTER ARTERIAL 24 HORAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HOLTER CARDIACO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "HOLTER TENSION ARTERIAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "INFECTOLOGIA PEDIATRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFIA BILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFIA CON TOMOSITESIS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MAMOGRAFIA UNILATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MARCACION CON ARPON",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MARCACION CON CLIP",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MONITOREO FETAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MONITOREO FETAL STRESS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "MORFOMETRIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "NEUROCIRUGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "NEUROSONOGRAFIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA COLUMNA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA HOMBRO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA PIE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "ORTOPEDIA Y TRAUMA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "OTORRINOLARINGOLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFISICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "PERFIL BIOFISICO MULTIPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "POLIPECTOMIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "PRUEBA DE ESFUERZO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA ABDOMEN SIMPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA ANTEBRAZO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA ARCO-CIGOMATICO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA BRAZO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CADERA PEDIATRICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CADERAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CALCANEO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CARA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CAVUM FARINGEO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CLAVICULA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA COLUMNA CERVICAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA CRANEO SIMPLE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA DE OMOPLATO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA DE PEÑASCOS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA DEDO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA ESTERNON",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA FEMUR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA HOMBRO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA HUESOS NASALES",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA MALAR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA MANO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA MAXILAR INFERIOR",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA ORBITA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA PIE",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA PIERNA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA PUÑO (MUNECA)",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA REJA COSTAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA RODILLA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA SACRO-COXIS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA SENOS PARANASALES",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA SILLA TURCA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RADIOGRAFIA TORAX AP. LATERAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RECTOSIGMOENDOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "RX. DE TOBILLO",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "TERAPIA FISICA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "TRANSFUSIóN INTRAUTERINA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "TRANSITO INTESTINAL",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "UROLOGIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "VIAS DIGESTIVAS ALTAS",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "VIDEO COLONOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "VIDEO ENDOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ],
            [
                "name" => "VULVOSCOPIA",
                "time_minutes" => 20,
                "data" => null
            ]
        ];

        Procedure::insert($procedures);*/
    }
}
