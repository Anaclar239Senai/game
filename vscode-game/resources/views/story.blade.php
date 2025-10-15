<!-- resources/views/game/story.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>História - Guardião de Elarion</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #2c3e50, #4ca1af);
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .story-screen {
            background: rgba(0, 0, 0, 0.8);
            padding: 3rem;
            border-radius: 15px;
            max-width: 700px;
            margin: 2rem;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .story-content h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 2rem;
            color: #4a90e2;
        }

        .story-text {
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 2rem;
        }

        .story-text p {
            margin-bottom: 1.5rem;
        }

        .story-btn {
            display: block;
            width: 200px;
            margin: 0 auto;
            padding: 15px 30px;
            background: #007acc;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            text-align: center;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .story-btn:hover {
            background: #005a9e;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="story-screen" id="tela-historia">
        <div class="story-content">
            <h2>A História de Elarion</h2>
            <div class="story-text">
                <p>Elarion é um mundo onde as forças da natureza — Fogo, Água, Terra e Ar — sustentam o equilíbrio da vida. Cada reino elemental é guardado por uma criatura mítica e um povo que representa seu elemento.</p>
                <p>Mas algo antigo e sombrio acordou nas profundezas da terra: O Vazio, uma força corrompida que consome elementos e transforma tudo em escuridão.</p>
                <p>Você é um Guardião escolhido pelos quatro reinos para impedir que o Vazio destrua Elarion. Sua jornada começa agora...</p>
            </div>
            <a href="{{ route('game.phase', 1) }}" class="story-btn" id="btn-iniciar-fase1">Iniciar Jornada</a>
        </div>
    </div>
</body>
</html>