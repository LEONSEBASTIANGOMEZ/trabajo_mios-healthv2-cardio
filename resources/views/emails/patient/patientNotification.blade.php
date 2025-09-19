@extends('layouts.appointment.base')

@section('content')
    <p>Estimado(a) <strong>{{ $nombre }}</strong>,</p>

    <p>Reciba un cordial saludo.</p>

    <p>Nos complace informarle que su información como paciente ha sido procesada satisfactoriamente en nuestra plataforma.</p>

    <p><strong>Fecha y hora del registro:</strong> {{ $fecha }}</p>

    <p>Gracias por confiar en nuestros servicios. Si tiene alguna duda, no dude en contactarnos.</p>
@endsection