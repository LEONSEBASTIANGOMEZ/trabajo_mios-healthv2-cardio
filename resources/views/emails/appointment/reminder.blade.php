@extends('layouts.appointment.base')

@section('content')
    <p>Estimado(a) <strong>{{ $client }}</strong>,</p>

    <p>Reciba un cordial saludo.</p>

    <p>Nos permitimos recordarle que tiene una cita médica agendada y requerimos su confirmación para asegurar su asistencia. Agradecemos que revise los detalles a continuación y confirme su disponibilidad:</p>

    
    <x-appointment.details-table :appointments="$appointments" />

    <br>

    <p>Para confirmar su asistencia, por favor haga clic en el siguiente botón:</p>

    <p style="text-align: center; margin: 30px 0;">
        <a href="{{ $confirmationUrl }}" target="_blank"
           style="background-color: #00acc1 ; color: #ffffff; padding: 14px 24px;
                  text-decoration: none; border-radius: 6px; font-weight: bold;">
            Confirmar Asistencia
        </a>
    </p>

      
    <p>En caso de no poder asistir, le solicitamos informarnos con antelación para brindarle una nueva alternativa de programación.</p>

    <p>Agradecemos su atención y la confianza depositada en nuestros servicios.</p>
</div>
@endsection
