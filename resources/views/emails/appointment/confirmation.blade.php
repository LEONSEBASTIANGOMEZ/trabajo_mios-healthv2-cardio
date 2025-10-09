@extends('layouts.appointment.base')
@section('title', 'Confirmación de Citas Médicas')

@section('content')

    <p class="greeting" style="font-family: Arial, sans-serif; color: #e6004b; font-size: 20px; font-weight: bold; margin: 0 0 10px; text-align: left;">
        Estimado(a) {{ $client }}
    </p>

    <p style="margin: 20px 0;">
        Reciba un cordial saludo.
    </p>

    <p style="margin: 20px 0;">
        Le informamos que sus citas médicas han sido confirmadas. A continuación, encontrará el detalle correspondiente para su información:
    </p>

    <p style="font-weight: bold; margin: 0 0 20px;">Cita agendada</p>

    <x-appointment.details-table :appointments="$appointments"/>

    <br>

    @if ($modality == "Presencial")
        <x-appointment.modality.on-site :ubicacion="$ubicacion"/>
        <x-appointment.recommendations :recommendations="$recommendations"/>
    @else
        <x-appointment.modality.teleconsult/>
    @endif 
@endsection