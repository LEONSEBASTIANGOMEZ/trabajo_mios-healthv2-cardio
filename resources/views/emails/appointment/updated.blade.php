@extends('layouts.appointment.base')

@section('content')
<div>
    <p>Buen día, sus datos han sido actualizados. Los nuevos datos de sus citas son los siguientes:</p>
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
