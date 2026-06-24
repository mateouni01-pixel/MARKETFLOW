<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Acceso')</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <div class="auth-wrap">
        <div class="card auth-card">
            @yield('content')
        </div>
    </div>
</body>
</html>
