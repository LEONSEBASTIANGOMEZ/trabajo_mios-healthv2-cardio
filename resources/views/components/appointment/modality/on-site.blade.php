@php
    $locationFull = '';

    if (stripos($ubicacion, 'TORRE') !== false || stripos($ubicacion, 'PISO') !== false) {
        $locationFull = ' - LaCardio, Calle 163A # 13B-60';
    } elseif (stripos($ubicacion, 'CONSULTORIO') !== false || stripos($ubicacion, 'CONSULT') !== false) {
        $locationFull = ' - LaCardio 102, Av. Carrera 19 # 102-31';
    }

    $extendedLocation = $ubicacion . $locationFull;
@endphp

<div>
    <p>Modalidad: Presencial</p>  
    <p>Ubicación: {{ $extendedLocation }}</p>
</div>
