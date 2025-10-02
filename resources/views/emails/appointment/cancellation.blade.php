@extends('layouts.appointment.base')
@section('title', 'Notificación de Cita Cancelada')

@section('content')
    
    <p class="greeting" style="font-family: Arial, sans-serif; color: #e6004b; font-size: 20px; font-weight: bold; margin: 0 0 10px; text-align: left;">
        Estimado(a) {{ $client }} 
    </p>

    <p style="margin: 20px 0;">
        Reciba un cordial saludo.
    </p>

    <p style="margin: 20px 0;">
        El motivo de esta comunicación es para compartirle que su cita se encuentra CANCELADA. Lo invitamos a comunicarse con nosotros a través de la línea 601 7563426 , o a través de la línea de WhatsApp al 3178938441 de 07:00 am a 05:00 pm de lunes a viernes y los sábados de 08:00am a 12:00pm para reprogramar.
    </p>
    
    <p style="font-weight: bold; margin: 0 0 20px;">Cita Cancelada</p>

    <x-appointment.details-table :appointments="$appointments"/>
    
    <br>

    @if ($modality == 'Presencial')
        <x-appointment.modality.on-site :ubicacion="$ubicacion"/>
    @else
        <x-appointment.modality.teleconsult/>
    @endif
@endsection