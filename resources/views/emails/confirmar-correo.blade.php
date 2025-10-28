<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmar preregistro</title>
</head>
<body>
    <h2>Hola {{ $nombre }},</h2>
    <p>Gracias por preregistrarte. Para confirmar tu correo, haz clic en el siguiente enlace:</p>
    <p>
        <a href="{{ $urlConfirmacion }}">Confirmar correo</a>
    </p>
    <p>Si no hiciste este preregistro, puedes ignorar este mensaje.</p>
</body>
</html>
