<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0">
    <title>PORTAL HEALTH</title>
</head>
<style>
    body {
        font-family: "adobe-clean", sans-serif;
    }
</style>
<body>
    <div style="padding: 1px; background-color: #5BB7D6; font-size: 50px; text-align: center;color: #ffffff;padding: 15px">
        <b>Portal HEALTH</b>
    </div>
    <div style="background-color: #ffffff; padding: 30px">
        Hola!<br><br>
        Usa el siguiente codigo para verificar tu cuenta<br>
        <ul>
            <li><b>Nombre:            </b> {{ $params["nombre"] }}</li>
            <li><b>Identificación:    </b> {{ $params["identificacion"] }}</li>
            <li><b>Correo Electrónico:</b> {{ $params["correo"] }}</li>
            <li><b>Codigo:            </b> {{ $params["codigo"] }}</li>
            <li><b>Ubicación:         </b> {{ $params["ubicacion"]}}</li>             
        </ul>
    </div>

</body>
</html>

