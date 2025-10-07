@if (!empty($recommendations))
   
    <p style="font-family: Arial, sans-serif; color: #000000; font-size: 18px; font-weight: bold; margin: 25px 0 15px; text-align: left; border-bottom: 1px solid #e5e5e5; padding-bottom: 5px;">
        Recomendaciones
    </p>
    {{-- <p style="margin: 0 0 5px;">Consultorio: {{$consultingRoom}}</p> --}}
    <p style="margin: 0;">{{ $recommendations }}</p>
@endif