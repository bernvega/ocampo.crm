<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="referrer" content="no-referrer">
    <title>Abriendo Soporte OCA</title>
</head>
<body>
    <p>Abriendo Soporte OCA…</p>
    <form id="soporteoca-sso" method="post" action="{{ $action }}">
        <input type="hidden" name="assertion" value="{{ $assertion }}">
        <noscript>
            <button type="submit">Continuar a Soporte OCA</button>
        </noscript>
    </form>
    <script>
        document.getElementById('soporteoca-sso').submit();
    </script>
</body>
</html>
