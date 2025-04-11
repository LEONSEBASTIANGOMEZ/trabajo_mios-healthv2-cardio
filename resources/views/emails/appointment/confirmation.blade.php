@extends('layouts.appointment.base')

@section('content')
<div>
    <p>Buen día, el motivo por el cual nos contactamos es para llevar a cabo la notificación de la confirmación de sus citas.</p>
    <br>
    <br>
    <p>Paciente: {{$client}}</p>
    <br>
    <p>Citas.</p>
    <br>
    <x-appointment.details-table :appointments="$appointments"/>
    <br>
    @if ($modality == "Presencial")
        <x-appointment.modality.on-site/>
        <x-appointment.recommendations :consulting-room="$consultingRoom" :ubicacion="$ubicacion"/>
    @else
        <x-appointment.modality.teleconsult/>
    @endif
</div>
@endsection
