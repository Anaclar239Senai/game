<!-- resources/views/layouts/game.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardião de Elarion</title>
    <link rel="stylesheet" href="{{ asset('css/game.css') }}">
    @stack('styles')
</head>
<body>
    @yield('content')
    <script src="{{ asset('js/game.js') }}"></script>
    @stack('scripts')
</body>
</html>