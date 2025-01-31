@extends("layouts.appointment")

@section("content")
    <div>
        <p>
            El motivo por el cual nos estuvimos comunicando es para compartirle que su cita de {{$appointment_code}} asignada para el día {{$date}} a las {{$time}} se encuentra CANCELADA,
        </p>
        <p>
            lo invitamos a comunicarse con nosotros a través de la línea 6672720 - 7395353, o a través de la línea de WhatsApp al 3178938441 de 07:00 am a 05:00 pm de lunes a viernes y los sábados de 08:00am a 12:00pm.
        </p>
        <p>Paciente: {{$patient_name}}</p>
        <p>
            Fecha: {{$date}}
            <br>
            Hora: {{$time}}
            <br>
            Especialidad: {{$specialty_name}}
            <br>
            Medico: {{$doctor_name}}
            <br>
            Ubicación: {{$room}}
            <br>
            Reserva: {{$appointment_code}}
        </p>
        <p>
            En LaCardio, le entregamos al mundo la mejor medicina con corazón.
        </p>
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
