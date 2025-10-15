<!-- resources/views/game/index.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guardião de Elarion</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(45deg, #1a1a2e, #16213e, #0f3460);
            color: white;
            height: 100vh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .background {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        .overlay {
            position: absolute;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.6);
            z-index: 1;
        }
        .vortex {
            position: absolute;
            width: 300px; height: 300px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            animation: spin 15s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .title {
            font-size: 4rem;
            margin-bottom: 3rem;
            text-shadow: 0 0 30px rgba(0,122,204,0.8);
            z-index: 2;
        }
        .menu {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            z-index: 2;
        }
        .btn {
            display: inline-block;
            padding: 18px 40px;
            text-decoration: none;
            color: white;
            border-radius: 10px;
            font-size: 1.3rem;
            font-weight: bold;
            transition: all 0.3s ease;
            border: 3px solid transparent;
            min-width: 250px;
        }
        .btn:hover { transform: translateY(-5px); }
        .fogo { background: linear-gradient(45deg, #ff6b35, #ff8e53); }
        .agua { background: linear-gradient(45deg, #4a90e2, #6ab0ff); }
        .terra { background: linear-gradient(45deg, #8b4513, #a0522d); }
        .ar { background: linear-gradient(45deg, #87ceeb, #a6e3ff); }
    </style>
</head>
<body>
    <div class="background">
        <div class="overlay"></div>
        <div class="vortex"></div>
        <h1 class="title">Guardião de Elarion</h1>
        <div class="menu">
            <a href="{{ route('game.customization') }}" class="btn fogo">Novo Jogo</a>
            <a href="#" class="btn agua">Continuar</a>
            <a href="#" class="btn terra">Configurações</a>
            <a href="#" class="btn ar">Sair</a>
        </div>
    </div>
</body>
</html>