@extends('layouts.appointment.appointment')

@section('content')
<div>
    <p>Buen día, el motivo por el cual nos contactamos es para llevar a cabo la notificación de la confirmación de sus citas.</p>
    <br>
    <br>
    <p>Paciente: {{$client}}</p>
    <br>
    <p>Citas.</p>
    <br>
    <table>
        <thead>
            <tr>
                <th>Reserva</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Especialidad</th>
                <th>Examen</th>
                <th>Medico</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($appointments as $appointment)
                <tr>
                    <td>{{$appointment["appointmentCode"]}}</td>
                    <td>{{$appointment["date"]}}</td>
                    <td>{{$appointment["hour"]}}</td>
                    <td>{{$appointment["specialty"]}}</td>
                    <td>{{$appointment["procedure"]}}</td>
                    <td>{{$appointment["doctor"]}}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    @yield('appointment-modality')
    <p>Modalidad: Presencial</p>
    <p>Ubicación: La cardio - Cl. 163a #13B-60 [torre] [piso] {{$consultingRoom}}</p>
    <p>Recomendaciones: Presentarse con 40 minutos de anticipación para facturación con el documento, orden médica y autorización.</p>
    <br>
    <br>
    <br>
    <p>
        Queremos que califiques tu  experiencia de atención y  servicio de este canal de comunicación, te invitamos a responder una breve encuesta:
    </p>
    <a
        class="btn btn-blue border-rounded"
        href="https://www.xcustomer360app.com/lacardio/enc-gestorcorreo/gestordecorreoelectronico?e=xt"
        target="_blank"
    >
        Click aqui!!
    </a>
</div>
@endsection
