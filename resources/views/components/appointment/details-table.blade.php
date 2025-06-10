<div>
    <table style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>Reserva</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Especialidad</th>
                <th>Examen</th>
                <th>Médico</th>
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
</div>
