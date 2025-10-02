<!--
Plantilla de notificación al paciente luego de completar
exitosamente su registro de citas o actualización de datos.

Se integra en: patientNotification.blade, confirmation.blade, reminder.blade, updated.blade, cancellation.blade, 

El mensaje incluye información básica como la fecha de la operación
y el nombre del paciente registrado o actualizado.

Autor: Yulisa Jiménez
Fecha de modificación: 2025-10-01
-->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notificación LaCardio')</title>
    <style>
        :root {
            --primary-color: #e6004b; 
            --secondary-color: #004d99;
            --text-dark: #333333;
            --light-grey: #f8f8f8;
        }

        * {
            font-family: Arial, sans-serif !important;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        td {
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e5e5e5;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }
        .greeting {
            color: var(--primary-color, #e6004b);
            font-size: 26px;
            font-weight: bold;
            margin: 0 0 10px;
            text-align: left;
        }
        .content-block {
            padding: 30px;
            text-align: left;
            color: var(--text-dark, #333333);
            font-size: 15px;
            line-height: 1.6;
        }
        .data-table-container {
            border: 1px solid #e5e5e5;
            border-radius: 5px;
            overflow: hidden;
            margin: 20px 0;
        }
        .data-label {
            font-size: 13px;
            color: #666666;
            padding: 10px 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
            background-color: var(--light-grey, #f8f8f8);
        }
        .data-value {
            font-size: 15px;
            color: var(--text-dark, #333333);
            font-weight: bold;
            padding: 10px 15px;
            text-align: left;
            border-bottom: 1px solid #f0f0f0;
        }
        .highlight-bar {
            background-color: var(--secondary-color, #004d99);
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            padding: 15px 30px;
            text-align: center;
        }
        .link {
            color: var(--secondary-color, #004d99) !important;
            text-decoration: none;
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#f4f4f4;">

<center style="width:100%; table-layout:fixed; background-color:#f4f4f4;">
    
    <table role="presentation" class="container" style="max-width:600px; margin:20px auto; background-color:#ffffff; width:100%; border: 1px solid #e5e5e5; box-shadow: 0 4px 8px rgba(0,0,0,0.05);">

        <tr>
            <td class="header" 
                style="
                    text-align: center; 
                    padding: 25px 30px 15px; 
                    border-bottom: 1px solid #dcdcdc; 
                    border-top: 1px solid #ffffff; 
                    box-shadow: 0 1px 0 rgba(255,255,255,0.7) inset, 
                                0 -1px 0 rgba(0,0,0,0.05) inset;
                    background-color: #fefefe;">

                <img src="https://subsidioimagenespublicas.montechelo.com.co/fci-logo.png"    
                   alt="Fundación Cardioinfantil Logo"
                   width="200"
                   style="display:block; margin:0 auto; width:100%; max-width:350px; height:auto;">
            </td>
        </tr>
        
        <tr>
            <td class="content-block" style="padding: 30px; text-align: left; color: #333333; font-size: 15px; line-height: 1.6;">
                @yield('content')
            </td>
        </tr>
        <tr>
            <td style="padding: 30px 30px 30px; font-size: 15px; line-height: 1.6; color: #333333; text-align: left; border-top: 1px solid #f0f0f0;">
                <p style="margin:0; font-size:14px; line-height:1.4;">
                   Nota: Este correo ha sido enviado automáticamente; por favor, no responda a esta dirección.
                   Si requiere asistencia adicional o desea agendar una cita, lo invitamos a comunicarse a nuestras líneas de atención:
                </p>

                <ul style="margin:8px 0 0; padding-left:15px; font-size:14px; line-height:1.4;">
                    <li><strong>Teléfono fijo:</strong> +57 601 7563426</li>
                    <li><strong>Línea gratuita nacional:</strong> 01 8000 128 818</li>
                    <li><strong>Línea de agendamiento:</strong> 317 893 8441</li>
                </ul>
            </td>
        </tr>
        
        <tr>
            <td style="padding:20px 30px; font-size:12px; color:#666666; text-align:left; border-top:1px solid #e5e5e5;">
                <p style="margin:0 0 5px; font-weight:bold; font-size:15px; color:#333333;">
                    Atentamente,
                </p>
                <div style="margin-top:15px;">
                    <img src="https://subsidioimagenespublicas.montechelo.com.co/la-cardio.png"  
                         alt="Firma institucional LaCardio"
                         width="100"
                         style="display:block; margin-top:1px; width:100%; max-width:250px; height:auto;">
                </div>
            </td>
        </tr>
        
        <tr>
            <td style="padding:20px 30px; font-size:10px; color:#888888; line-height:1.5; text-align:justify; background-color: #eeeeee; border-top: 1px solid #e5e5e5;">
                AVISO LEGAL: Este mensaje podría contener información clasificada o reservada de uso confidencial, por lo cual está dirigido exclusivamente a su destinatario y 
                no podrá ser compartido o modificado sin la autorización previa y expresa del remitente. Si usted ha recibido por error este mensaje, por favor destrúyalo y avise 
                a su remitente. Las opiniones, comentarios y/o conclusiones que contenga este mensaje son exclusivas de su autor y no necesariamente representan la opinión oficial 
                de la institución. Cualquier uso o divulgación no autorizada de información confidencial generará las consecuencias civiles, disciplinarias, penales, fiscales y las 
                demás previstas en la legislación colombiana. El receptor de este mensaje deberá verificar posibles códigos maliciosos de este correo o sus adjuntos, por lo cual LaCardio 
                no asumirá responsabilidad alguna por daños generados por esta causa. LaCardio está comprometida con el cumplimiento del régimen de protección de datos personales en virtud 
                de lo dispuesto en la ley 1581 de 2012, por lo cual lo invitamos a consultar nuestra política en <a href="https://lacardio.org"  class="link" style="color:#004d99; text-decoration:none;">https://lacardio.org</a>.
                Si tiene alguna duda o inquietud sobre el particular, puede comunicarse al correo 
                <a href="datospersonales@lacardio.org" class="link" style="color:#004d99; text-decoration:none;">datospersonales@lacardio.org</a>.
                </br>
                En LaCardio somos íntegros, por eso si conoce un presunto caso de corrupción, fraude, soborno o cualquier conducta contraria a nuestra cultura y ética organizacional puede denunciarla al correo
                <a href="somostransparentes@lacardio.org" class="link" style="color:#004d99; text-decoration:none;">somostransparentes@lacardio.org</a>.
            </td>
        </tr>

    </table>
</center>

</body>
</html>