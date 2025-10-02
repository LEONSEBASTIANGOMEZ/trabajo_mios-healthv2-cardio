<div>
    <p style="font-family: Arial, sans-serif; color: #000000; font-size: 18px; font-weight: bold; margin: 25px 0 15px; text-align: left; border-bottom: 1px solid #e5e5e5; padding-bottom: 5px;">
        Detalles de la Cita
    </p>
    
    <div class="data-table-container" style="border: 1px solid #e5e5e5; border-radius: 5px; overflow: hidden; margin: 20px 0;">
        <table role="presentation" width="100%" style="border-collapse: collapse; width:100%;">
            <thead>
                <tr style="background-color: #f8f8f8;">
                    <th width="15%" class="data-label" style="font-size: 13px; color: #666666; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">Reserva</th>
                    <th width="15%" class="data-label" style="font-size: 13px; color: #666666; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">Fecha</th>
                    <th width="15%" class="data-label" style="font-size: 13px; color: #666666; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">Hora</th>
                    <th width="25%" class="data-label" style="font-size: 13px; color: #666666; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">Especialidad/Examen</th>
                    <th width="30%" class="data-label" style="font-size: 13px; color: #666666; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">Médico</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($appointments as $appointment)
                    <tr>
                        <td class="data-value" style="font-size: 15px; color: #333333; font-weight: bold; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">{{$appointment["appointmentCode"]}}</td>
                        <td class="data-value" style="font-size: 15px; color: #333333; font-weight: bold; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">{{$appointment["date"]}}</td>
                        <td class="data-value" style="font-size: 15px; color: #333333; font-weight: bold; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">{{$appointment["hour"]}}</td>
                        <td class="data-value" style="font-size: 15px; color: #333333; font-weight: bold; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">{{$appointment["procedure"] ?? $appointment["specialty"]}}</td> 
                        <td class="data-value" style="font-size: 15px; color: #333333; font-weight: bold; padding: 10px 15px; text-align: left; border-bottom: 1px solid #f0f0f0;">{{$appointment["doctor"]}}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>