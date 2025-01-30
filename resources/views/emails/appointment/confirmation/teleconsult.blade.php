@extends('layouts.appointment')

@section('content')
<div>
    <p>Bogotá, {{now()->format('d-m-Y')}}</p>
    <br>
    <p>Señor(a)</p>
    <br>
    <br>
    <p>
        <b>{{$dataClient['first_name']}} {{$dataClient['last_name']}}</b>
    </p>
    <br>
    <br>
    <p>
        Reciba un cordial saludo, la presente es con el fin de remitir la preparación para su cita de {{$procedure_name}} agendada para el día {{$start}}, procedimiento que se efectuará por Teleconsulta.
    </p>
    <br>
    <br>
    <p>
        Los pacientes que presenten alguna de estas condiciones deben venir con un acompañante adulto durante su atención.
    </p>
    <ul>
        <li>Paciente con algún dispositivo para caminar (bastón, muletas,caminador,silla de ruedas).</li>
        <li>Paciente menor de 5 años y mayor de 65 años.</li>
        <li>Paciente con limitación física.</li>
        <li>Mujeres en último trimestre de gestación</li>
    </ul>
    <br>
    <br>
    <br>
    <p>
        Por favor tener en cuenta las indicaciones que se encuentran en el PDF anexo al correo.
    </p>
    <br>
    <br>
    <p>
        Gracias por elegirnos.
    </p>
    <br>
    <p>{{$campaign_name}}</p>
</div>
@endsection
