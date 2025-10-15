<!-- resources/views/game/final.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decisão Final - Elarion</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0a1a2a, #1a2a3a);
            color: #e0e0ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .phase-screen {
            max-width: 1000px;
            width: 100%;
            background: rgba(20, 30, 50, 0.9);
            border-radius: 15px;
            box-shadow: 0 0 40px rgba(0, 122, 204, 0.5);
            overflow: hidden;
            border: 2px solid #007acc;
        }
        
        .phase-content {
            padding: 40px;
        }
        
        h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 30px;
            color: #4a90e2;
            text-shadow: 0 0 15px rgba(74, 144, 226, 0.5);
        }
        
        .phase-text {
            font-size: 1.2rem;
            line-height: 1.7;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .phase-text p {
            margin-bottom: 15px;
        }
        
        .final-choices {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        
        .choice-card {
            background: rgba(255,255,255,0.1);
            padding: 25px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            text-align: center;
        }
        
        .choice-card:hover {
            background: rgba(255,255,255,0.15);
            transform: translateY(-5px);
            border-color: #4a90e2;
        }
        
        .choice-card.selected {
            background: rgba(0,122,204,0.3);
            border: 2px solid #007acc;
            transform: translateY(-2px);
        }
        
        .choice-card h3 {
            font-size: 1.4rem;
            margin-bottom: 10px;
            color: #4a90e2;
        }
        
        .choice-card p {
            font-size: 1rem;
            opacity: 0.9;
        }
        
        .final-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        
        .final-btn {
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            color: white;
            cursor: pointer;
            font-size: 1.1rem;
            font-weight: bold;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .final-btn:hover:not(:disabled) {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .final-btn.sacrifice { 
            background: linear-gradient(135deg, #ff6b35, #e55627);
            border-color: #ff8c5a;
        }
        
        .final-btn.balance { 
            background: linear-gradient(135deg, #4a90e2, #357abd);
            border-color: #6ba8e7;
        }
        
        .final-btn.dominion { 
            background: linear-gradient(135deg, #8b4513, #6b3410);
            border-color: #a0562b;
        }

        .final-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }
        
        .player-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
            border-left: 5px solid #4a90e2;
        }

        .alert {
            background: rgba(255, 193, 7, 0.2);
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            text-align: center;
            display: none;
        }

        .selection-info {
            background: rgba(0, 122, 204, 0.2);
            border: 1px solid #007acc;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            text-align: center;
            display: none;
        }
    </style>
</head>
<body>
    <div class="phase-screen phase-4" id="tela-fase4">
        <div class="phase-content">
            @if(isset($player))
            <div class="player-info">
                <h3>Guardião: {{ $player->name }}</h3>
                <p>Elemento: {{ ucfirst($player->element) }} | Classe: {{ ucfirst($player->class) }} | Pontuação: {{ $player->score }}</p>
            </div>
            @endif

            <h2>Fase Final: A Decisão que Moldará Elarion</h2>
            <div class="phase-text">
                <p>Após uma batalha épica contra o Vazio Corrompido, você emerge vitorioso. Agora, diante dos fragmentos do poder ancestral, você deve tomar a decisão que determinará o futuro de todos os reinos elementais.</p>
                
                <p>O núcleo pulsante do Vazio paira diante de você, contido mas ainda perigoso. Os Guardiões Elementais aparecem ao seu redor, aguardando silenciosamente sua escolha:</p>
                
                <div class="final-choices">
                    <div class="choice-card" data-choice="sacrifice">
                        <h3>💫 Sacrifício Nobre</h3>
                        <p>Use sua própria essência vital para selar o Vazio para sempre, garantindo paz eterna para Elarion.</p>
                    </div>
                    
                    <div class="choice-card" data-choice="balance">
                        <h3>⚖️ Equilíbrio Perfeito</h3>
                        <p>Integre o Vazio aos elementos existentes, criando um novo equilíbrio cósmico.</p>
                    </div>
                    
                    <div class="choice-card" data-choice="dominion">
                        <h3>👑 Domínio Absoluto</h3>
                        <p>Absorva o poder do Vazio e torne-se o governante supremo de todos os reinos.</p>
                    </div>
                </div>
                
                <p><strong>Cada caminho levará a um destino diferente para Elarion. Escolha com sabedoria!</strong></p>
            </div>

            <!-- Mensagens de feedback -->
            <div id="alert-message" class="alert">
                ⚠️ Por favor, selecione uma opção antes de continuar.
            </div>

            <div id="selection-info" class="selection-info">
                ✅ Opção selecionada: <strong id="selected-choice-text"></strong>
            </div>

            <!-- Formulário -->
            <form action="{{ route('game.make-choice') }}" method="POST" id="final-form">
                @csrf
                <input type="hidden" name="choice" id="final-choice">
                
                <div class="final-buttons">
                    <!-- ⭐⭐ CORREÇÃO: Botões como type="button" com onclick -->
                    <button type="button" class="final-btn sacrifice" onclick="submitChoice('sacrifice')" disabled>Fazer Sacrifício</button>
                    <button type="button" class="final-btn balance" onclick="submitChoice('balance')" disabled>Estabelecer Equilíbrio</button>
                    <button type="button" class="final-btn dominion" onclick="submitChoice('dominion')" disabled>Assumir o Domínio</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let selectedChoice = null;
        const choiceCards = document.querySelectorAll('.choice-card');
        const finalButtons = document.querySelectorAll('.final-btn');
        const finalChoiceInput = document.getElementById('final-choice');
        const finalForm = document.getElementById('final-form');
        const alertMessage = document.getElementById('alert-message');
        const selectionInfo = document.getElementById('selection-info');
        const selectedChoiceText = document.getElementById('selected-choice-text');

        // Mapeamento dos nomes das escolhas
        const choiceNames = {
            'sacrifice': 'Sacrifício Nobre',
            'balance': 'Equilíbrio Perfeito', 
            'dominion': 'Domínio Absoluto'
        };

        // Selecionar carta ao clicar
        choiceCards.forEach(card => {
            card.addEventListener('click', function() {
                // Remover seleção anterior
                choiceCards.forEach(c => c.classList.remove('selected'));
                
                // Selecionar nova carta
                this.classList.add('selected');
                selectedChoice = this.dataset.choice;
                finalChoiceInput.value = selectedChoice;
                
                // Atualizar informações visuais
                selectedChoiceText.textContent = choiceNames[selectedChoice];
                selectionInfo.style.display = 'block';
                alertMessage.style.display = 'none';
                
                // Habilitar todos os botões
                finalButtons.forEach(btn => {
                    btn.disabled = false;
                });

                console.log('Opção selecionada:', selectedChoice);
            });
        });

        // ⭐⭐ FUNÇÃO CORRIGIDA: Enviar escolha
        function submitChoice(choice) {
            if (!selectedChoice) {
                alertMessage.style.display = 'block';
                alertMessage.scrollIntoView({ behavior: 'smooth' });
                return;
            }

            // Confirmar escolha
            const choiceName = choiceNames[choice];
            const confirmMessage = `Você escolheu: ${choiceName}\n\nEsta decisão determinará o futuro de Elarion. Tem certeza?`;
            
            if (confirm(confirmMessage)) {
                // Desabilitar botões para prevenir envio duplo
                finalButtons.forEach(btn => {
                    btn.disabled = true;
                    btn.innerHTML = 'Processando...';
                });

                // Adicionar efeito visual
                const selectedButton = Array.from(finalButtons).find(
                    btn => btn.getAttribute('onclick').includes(choice)
                );
                if (selectedButton) {
                    selectedButton.style.transform = 'scale(0.95)';
                }

                // Definir a escolha e enviar formulário
                finalChoiceInput.value = choice;
                console.log('Enviando escolha:', choice);
                finalForm.submit();
            }
        }

        // Efeito de entrada para o texto
        document.addEventListener('DOMContentLoaded', function() {
            const phaseText = document.querySelector('.phase-text');
            const originalHTML = phaseText.innerHTML;
            phaseText.innerHTML = '';
            phaseText.style.opacity = '0';
            
            setTimeout(() => {
                phaseText.innerHTML = originalHTML;
                phaseText.style.transition = 'opacity 1s ease';
                phaseText.style.opacity = '1';
            }, 500);
        });
    </script>
</body>
</html>