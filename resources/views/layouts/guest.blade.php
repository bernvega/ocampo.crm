<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>
    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/variables.css', 'resources/css/login.css', 'resources/js/login.js'])
</head>

<body>
    <div class="page">
        <div class="login-split">
            <div class="login-visual">
                <canvas id="canvas"></canvas>
            </div>

            @yield('content')

        </div>
    </div>
</body>
</html>
