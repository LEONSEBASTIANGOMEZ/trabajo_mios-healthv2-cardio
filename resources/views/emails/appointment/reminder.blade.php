@extends('layouts.appointment.base')
@section('title', 'Recordatorio y Confirmación de Cita')

@section('content')
    <p class="greeting" style="font-family: Arial, sans-serif; color: #e6004b; font-size: 20px; font-weight: bold; margin: 0 0 10px; text-align: left;">
        Estimado(a) {{ $client }}
    </p>

    <p style="margin: 20px 0;">
        Reciba un cordial saludo.
    </p>

    <p style="margin: 0 0 20px;">
        Nos permitimos recordarle que tiene una cita médica agendada y requerimos su confirmación para asegurar su asistencia. Agradecemos que revise los detalles a continuación y confirme su disponibilidad:
    </p>
     
    <p style="font-weight: bold; margin: 0 0 20px;">Recordatorio Cita</p>

    <x-appointment.details-table :appointments="$appointments" />

    <br>

    <p style="margin: 0 0 10px;">Para confirmar su asistencia, por favor haga clic en el siguiente botón:</p>

    <p style="text-align: center; margin: 30px 0;">
        <a href="{{ $confirmationUrl }}" target="_blank"
           style="background-color: #213567 ; color: #ffffff; padding: 14px 24px;
                  text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block;">
            Confirmar Asistencia
        </a>
    </p>
    
    <p style="margin: 20px 0 0;">
        En caso de no poder asistir, le solicitamos informarnos con antelación para brindarle una nueva alternativa de programación.
    </p>
@endsection