@extends('layouts.appointment.base')

@section('content')
<div>
    <p>El motivo de esta comunicación es para compartirle que su cita se encuentra CANCELADA, lo invitamos a comunicarse con nosotros a través de la línea 6672720 - 7395353, o a través de la línea de WhatsApp al 3178938441 de 07:00 am a 05:00 pm de lunes a viernes y los sábados de 08:00am a 12:00pm.</p>
    <br>
    <br>
    <p>Paciente: {{$client}}</p>
    <br>
    <x-appointment.details-table :appointments="$appointments"/>
    <br>
    @if ($modality == "Presencial")
        <x-appointment.modality.on-site :consulting-room="$consultingRoom" :ubicacion="$ubicacion"/>
        
    @else
        <x-appointment.modality.teleconsult/>
    @endif
</div>
@endsection
