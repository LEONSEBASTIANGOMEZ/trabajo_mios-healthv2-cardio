@extends('layouts.appointment.base')
@section('title', 'Confirmación de Registro-Actualización de Paciente')

@section('content')
    <p class="greeting" style="font-family: Arial, sans-serif; color: #e6004b; font-size: 20px; font-weight: bold; margin: 0 0 10px; text-align: left;">
        Estimado(a) {{ $nombre }}
    </p>

    <p style="margin: 20px 0;">
        Reciba un cordial saludo.
    </p>

    <p style="margin: 0 0 20px;">
        Nos complace informarle que su información como paciente ha sido procesada satisfactoriamente en nuestra plataforma.
    </p>

    <p style="font-family: Arial, sans-serif; color: #000000; font-size: 18px; font-weight: bold; margin: 25px 0 15px; text-align: left; border-bottom: 1px solid #e5e5e5; padding-bottom: 5px;">
        Detalles del Registro
    </p>

    <div class="data-table-container" style="border: 1px solid #e5e5e5; border-radius: 5px; overflow: hidden; margin: 20px 0;">
        <table role="presentation" width="100%" style="border-collapse: collapse; width:100%;">
            <tr>
                <td width="50%" class="data-label">
                    Fecha y hora del registro
                </td>
                <td width="50%" class="data-value">
                    {{ $fecha }}
                </td>
            </tr>
        </table>
    </div>
@endsection