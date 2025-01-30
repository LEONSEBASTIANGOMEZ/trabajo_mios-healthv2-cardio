@extends("layouts.appointment")

@section("content")
    <div>
        {{$specialty_ame}}
        {{$doctor_name}}
        {{$date}} - {{$time}} - {{$room}}
        {{$appointment_code}}
    </div>
@endsection
