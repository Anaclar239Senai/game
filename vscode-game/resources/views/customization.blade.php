<!-- resources/views/game/customization.blade.php -->
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personalização - Guardião de Elarion</title>
    <style>
        body {
            margin: 0; padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #1a1a2e, #16213e);
            color: white; min-height: 100vh;
        }
        .custom-screen { max-width: 800px; margin: 0 auto; padding: 2rem; }
        .custom-header { text-align: center; margin-bottom: 2rem; }
        .custom-section {
            background: rgba(255,255,255,0.1);
            padding: 1.5rem; border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        .options {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem; margin-top: 1rem;
        }
        .card {
            background: rgba(255,255,255,0.1);
            padding: 1rem; border-radius: 8px;
            text-align: center; cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        .card:hover { background: rgba(255,255,255,0.2); }
        .card.selected { border-color: #007acc; background: rgba(0,122,204,0.3); }
        .card span { font-size: 2rem; display: block; margin-bottom: 0.5rem; }
        .name-input {
            width: 100%; padding: 12px;
            border: 2px solid #007acc; border-radius: 5px;
            background: rgba(255,255,255,0.1); color: white;
            margin-top: 0.5rem;
        }
        .custom-buttons {
            display: flex; gap: 1rem;
            justify-content: center; margin-top: 2rem;
        }
        .custom-confirm-btn, .custom-back-btn {
            padding: 15px 30px; border-radius: 8px;
            text-decoration: none; transition: all 0.3s ease;
        }
        .custom-confirm-btn {
            background: #007acc; color: white; border: none;
        }
        .custom-back-btn { background: #666; color: white; }
    </style>
</head>
<body>
    <div class="custom-screen">
        <div class="custom-header">
            <h2>Personalização do Guardião</h2>
            <p>Escolha suas características e prepare-se para defender Elarion!</p>
        </div>

        <form action="{{ route('game.create-player') }}" method="POST">
            @csrf
            
            <div class="custom-section">
                <h2>Nome do Guardião</h2>
                <input type="text" name="name" class="name-input" placeholder="Digite o nome do seu guardião" required>
            </div>

            <div class="custom-section">
                <h2>Aparência</h2>
                <div class="options" id="aparencia">
                    <div class="card" data-value="Cabelo Longo"><span>💇‍♂️</span>Cabelo Longo</div>
                    <div class="card" data-value="Cabelo Curto"><span>✂️</span>Cabelo Curto</div>
                    <div class="card" data-value="Tranças"><span>🌀</span>Tranças</div>
                    <div class="card" data-value="Careca"><span>👤</span>Careca</div>
                </div>
                <input type="hidden" name="appearance" id="input-aparencia" required>
            </div>

            <div class="custom-section">
                <h2>Elemento</h2>
                <div class="options" id="elemento">
                    <div class="card" data-value="fogo"><span>🔥</span>Fogo</div>
                    <div class="card" data-value="agua"><span>💧</span>Água</div>
                    <div class="card" data-value="terra"><span>🌱</span>Terra</div>
                    <div class="card" data-value="ar"><span>🌪️</span>Ar</div>
                </div>
                <input type="hidden" name="element" id="input-elemento" required>
            </div>

            <div class="custom-section">
                <h2>Classe</h2>
                <div class="options" id="classe">
                    <div class="card" data-value="espadachim"><span>⚔️</span>Espadachim</div>
                    <div class="card" data-value="mago"><span>🧙</span>Mago</div>
                    <div class="card" data-value="arqueiro"><span>🏹</span>Arqueiro</div>
                    <div class="card" data-value="defensor"><span>🛡️</span>Defensor</div>
                </div>
                <input type="hidden" name="class" id="input-classe" required>
            </div>

            <div class="custom-buttons">
                <button type="submit" class="custom-confirm-btn">Confirmar Guardião</button>
                <a href="{{ route('game.index') }}" class="custom-back-btn">Voltar</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sections = ['aparencia', 'elemento', 'classe'];
            
            sections.forEach(section => {
                const cards = document.querySelectorAll(`#${section} .card`);
                const input = document.getElementById(`input-${section}`);
                
                cards.forEach(card => {
                    card.addEventListener('click', function() {
                        cards.forEach(c => c.classList.remove('selected'));
                        this.classList.add('selected');
                        input.value = this.dataset.value;
                    });
                });
            });
        });
    </script>
</body>
</html>