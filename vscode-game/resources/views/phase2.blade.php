<!-- resources/views/phase2.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A Jornada Elemental - Fase 2</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a1a3e, #2a2a5e);
            color: #e0e0ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .game-container {
            max-width: 900px;
            width: 100%;
            background: rgba(25, 25, 60, 0.9);
            border-radius: 15px;
            box-shadow: 0 0 40px rgba(30, 144, 255, 0.4);
            overflow: hidden;
            border: 2px solid #4a4a9a;
        }
        
        .game-header {
            background: linear-gradient(to right, #2a2a6e, #3a3a8e);
            padding: 25px;
            text-align: center;
            border-bottom: 3px solid #5a5aaa;
        }
        
        .game-title {
            font-size: 2.8rem;
            margin-bottom: 10px;
            color: #87ceeb;
            text-shadow: 0 0 15px rgba(135, 206, 235, 0.8);
        }
        
        .game-subtitle {
            font-size: 1.3rem;
            color: #b0e0ff;
            font-style: italic;
        }
        
        .game-content {
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 30px;
        }
        
        .player-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            border-left: 5px solid #87ceeb;
            margin-bottom: 20px;
        }
        
        .story-section {
            background: rgba(40, 40, 80, 0.7);
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #5a5aaa;
        }
        
        .story-title {
            font-size: 1.6rem;
            margin-bottom: 15px;
            color: #87ceeb;
            text-align: center;
        }
        
        .story-text {
            line-height: 1.7;
            font-size: 1.15rem;
            text-align: justify;
        }
        
        .realms-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 20px;
        }
        
        .realm {
            background: rgba(50, 50, 100, 0.8);
            border: 2px solid;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .realm:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(100, 150, 255, 0.5);
        }
        
        .realm.completed {
            background: rgba(50, 100, 50, 0.8);
        }
        
        .realm-fire { border-color: #ff6b35; }
        .realm-water { border-color: #4a90e2; }
        .realm-earth { border-color: #8b4513; }
        .realm-air { border-color: #87ceeb; }
        
        .realm-icon {
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .realm-fire .realm-icon { color: #ff6b35; }
        .realm-water .realm-icon { color: #4a90e2; }
        .realm-earth .realm-icon { color: #8b4513; }
        .realm-air .realm-icon { color: #87ceeb; }
        
        .realm-name {
            font-size: 1.4rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .realm-description {
            font-size: 1rem;
            color: #c0c0ff;
            margin-bottom: 15px;
            min-height: 60px;
        }
        
        .realm-status {
            font-size: 1rem;
            font-weight: bold;
            padding: 8px 15px;
            border-radius: 20px;
            background: rgba(0, 0, 0, 0.3);
        }
        
        .realm.completed .realm-status {
            background: rgba(50, 200, 50, 0.3);
            color: #70ff70;
        }
        
        .challenge-section {
            background: rgba(60, 40, 80, 0.8);
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #9370db;
            margin-top: 20px;
            display: none;
        }
        
        .challenge-title {
            font-size: 1.6rem;
            margin-bottom: 20px;
            color: #9370db;
            text-align: center;
        }
        
        .puzzle-container {
            background: rgba(70, 50, 100, 0.6);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        
        .puzzle-question {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-align: center;
            color: #d8bfd8;
        }
        
        .puzzle-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .puzzle-option {
            background: rgba(80, 60, 120, 0.8);
            padding: 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }
        
        .puzzle-option:hover {
            background: rgba(90, 70, 130, 0.9);
            border-color: #9370db;
        }
        
        .puzzle-option.correct {
            background: rgba(50, 120, 50, 0.8);
            border-color: #70ff70;
        }
        
        .puzzle-option.incorrect {
            background: rgba(120, 50, 50, 0.8);
            border-color: #ff7070;
        }
        
        .completion-section {
            background: rgba(40, 80, 40, 0.8);
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #70ff70;
            margin-top: 20px;
            display: none;
            text-align: center;
        }
        
        .completion-title {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #70ff70;
        }
        
        .completion-text {
            line-height: 1.7;
            font-size: 1.15rem;
            margin-bottom: 25px;
        }
        
        .controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        
        button {
            padding: 15px 30px;
            background: linear-gradient(to bottom, #5a5aaa, #4a4a9a);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #6a6aba;
            font-weight: bold;
        }
        
        button:hover {
            background: linear-gradient(to bottom, #6a6aba, #5a5aaa);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(100, 150, 255, 0.4);
        }
        
        button:active {
            transform: translateY(1px);
        }
        
        button:disabled {
            background: linear-gradient(to bottom, #3a3a5a, #2a2a4a);
            color: #707090;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            border-color: #4a4a6a;
        }
        
        .next-phase-btn {
            background: linear-gradient(to bottom, #70ff70, #50cc50);
            border-color: #90ff90;
            color: #003300;
        }
        
        .next-phase-btn:hover {
            background: linear-gradient(to bottom, #90ff90, #70dd70);
        }
        
        .progress-bar {
            width: 100%;
            height: 20px;
            background: rgba(60, 60, 100, 0.8);
            border-radius: 10px;
            margin: 20px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: linear-gradient(to right, #4a90e2, #87ceeb);
            border-radius: 10px;
            width: 0%;
            transition: width 0.5s ease;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1 class="game-title">A Jornada Elemental</h1>
            <p class="game-subtitle">Fase 2 — Viaje pelos reinos e supere seus desafios</p>
        </div>
        
        <div class="game-content">
            @if(isset($player))
            <div class="player-info">
                <h3>Guardião: {{ $player->name }}</h3>
                <p>Elemento: {{ ucfirst($player->element) }} | Classe: {{ ucfirst($player->class) }} | Pontuação: {{ $player->score }}</p>
            </div>
            @endif

            <div class="story-section">
                <h2 class="story-title">A Missão nos Quatro Reinos</h2>
                <p class="story-text">
                    Agora que você descobriu a verdade sobre o Vazio, deve viajar pelos quatro reinos elementais 
                    para recuperar as relíquias sagradas. Cada reino guarda um artefato de poder imenso que será 
                    crucial para enfrentar a fonte da corrupção. Sua jornada o levará através dos campos de lava 
                    do Reino do Fogo, as profundezas do Oceano Eternal, os picos montanhosos do Domínio da Terra 
                    e os céus tempestuosos do Reino dos Ventos.
                </p>
                
                <div class="progress-bar">
                    <div class="progress-fill" id="progress-fill"></div>
                </div>
                <div style="text-align: center; margin-bottom: 20px;">
                    <strong>Progresso: <span id="progress-text">0</span>/4 Reinos Concluídos</strong>
                </div>
            </div>
            
            <div class="realms-container">
                <div class="realm realm-fire" onclick="startRealmChallenge('fire')">
                    <div class="realm-icon">🔥</div>
                    <div class="realm-name">Reino do Fogo</div>
                    <div class="realm-description">
                        Campos de lava incandescente e vulcões ativos. Teste de coragem e resistência ao calor extremo.
                    </div>
                    <div class="realm-status" id="fire-status">Não Visitado</div>
                </div>
                
                <div class="realm realm-water" onclick="startRealmChallenge('water')">
                    <div class="realm-icon">💧</div>
                    <div class="realm-name">Oceano Eternal</div>
                    <div class="realm-description">
                        Profundezas abissais e correntes misteriosas. Teste de sabedoria e adaptabilidade.
                    </div>
                    <div class="realm-status" id="water-status">Não Visitado</div>
                </div>
                
                <div class="realm realm-earth" onclick="startRealmChallenge('earth')">
                    <div class="realm-icon">🌍</div>
                    <div class="realm-name">Domínio da Terra</div>
                    <div class="realm-description">
                        Montanhas imponentes e cavernas profundas. Teste de força e perseverança.
                    </div>
                    <div class="realm-status" id="earth-status">Não Visitado</div>
                </div>
                
                <div class="realm realm-air" onclick="startRealmChallenge('air')">
                    <div class="realm-icon">🌪️</div>
                    <div class="realm-name">Reino dos Ventos</div>
                    <div class="realm-description">
                        Céus tempestuosos e correntes de ar traiçoeiras. Teste de agilidade e intuição.
                    </div>
                    <div class="realm-status" id="air-status">Não Visitado</div>
                </div>
            </div>
            
            <div class="challenge-section" id="challenge-section">
                <h2 class="challenge-title" id="challenge-title">Desafio do Reino</h2>
                <div class="puzzle-container">
                    <div class="puzzle-question" id="puzzle-question"></div>
                    <div class="puzzle-options" id="puzzle-options"></div>
                </div>
                <div class="controls">
                    <button onclick="closeChallenge()">Voltar aos Reinos</button>
                </div>
            </div>
            
            <div class="completion-section" id="completion-section">
                <h2 class="completion-title">🎉 Todos os Reinos Concluídos!</h2>
                <p class="completion-text">
                    Parabéns, Guardião! Você superou todos os desafios dos quatro reinos elementais 
                    e recuperou as relíquias sagradas. Agora você possui o poder necessário para 
                    enfrentar o Vazio em seu núcleo. As relíquias brilham em suas mãos, cada uma 
                    representando a essência de seu elemento. O confronto final se aproxima...
                </p>
                <div class="controls">
                    <form action="{{ route('game.complete-phase', 2) }}" method="POST">
                        @csrf
                        <button type="submit" class="next-phase-btn">Viajar para a nova missão</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const realms = {
            fire: { completed: false, name: "Reino do Fogo" },
            water: { completed: false, name: "Oceano Eternal" },
            earth: { completed: false, name: "Domínio da Terra" },
            air: { completed: false, name: "Reino dos Ventos" }
        };

        const challenges = {
            fire: {
                question: "No Reino do Fogo, você encontra um antigo enigma: 'Consumo tudo que toco, mas a água me destrói. O que sou?'",
                options: [
                    { text: "O Vento", correct: false },
                    { text: "O Fogo", correct: true },
                    { text: "A Terra", correct: false },
                    { text: "O Vazio", correct: false }
                ]
            },
            water: {
                question: "Nas profundezas do Oceano Eternal, uma voz sussurra: 'Posso ser sólido, líquido ou gasoso, mas sempre mudo de forma. O que sou?'",
                options: [
                    { text: "O Ar", correct: false },
                    { text: "O Fogo", correct: false },
                    { text: "A Água", correct: true },
                    { text: "A Luz", correct: false }
                ]
            },
            earth: {
                question: "No Domínio da Terra, os cristais cantam: 'Sou a base de tudo, firme e forte. Sem mim, nada se sustenta. O que sou?'",
                options: [
                    { text: "A Terra", correct: true },
                    { text: "O Tempo", correct: false },
                    { text: "A Gravidade", correct: false },
                    { text: "A Escuridão", correct: false }
                ]
            },
            air: {
                question: "Nos céus do Reino dos Ventos, os ecos perguntam: 'Estou em todo lugar, mas não me veem. Posso ser suave ou devastador. O que sou?'",
                options: [
                    { text: "O Som", correct: false },
                    { text: "O Ar", correct: true },
                    { text: "O Espírito", correct: false },
                    { text: "O Pensamento", correct: false }
                ]
            }
        };

        let currentRealm = null;
        let completedRealms = 0;

        function startRealmChallenge(realm) {
            if (realms[realm].completed) return;

            currentRealm = realm;
            const challenge = challenges[realm];
            
            document.getElementById('challenge-title').textContent = `Desafio do ${realms[realm].name}`;
            document.getElementById('puzzle-question').textContent = challenge.question;
            
            const optionsContainer = document.getElementById('puzzle-options');
            optionsContainer.innerHTML = '';
            
            challenge.options.forEach((option, index) => {
                const optionElement = document.createElement('div');
                optionElement.className = 'puzzle-option';
                optionElement.textContent = option.text;
                optionElement.onclick = () => checkAnswer(option.correct, optionElement);
                optionsContainer.appendChild(optionElement);
            });
            
            document.getElementById('challenge-section').style.display = 'block';
            document.querySelector('.realms-container').style.opacity = '0.3';
        }

        function checkAnswer(isCorrect, element) {
            const options = document.querySelectorAll('.puzzle-option');
            options.forEach(opt => {
                opt.style.pointerEvents = 'none';
                if (opt.textContent === element.textContent) {
                    opt.classList.add(isCorrect ? 'correct' : 'incorrect');
                }
            });

            if (isCorrect) {
                setTimeout(() => {
                    completeRealm(currentRealm);
                    closeChallenge();
                }, 1500);
            } else {
                setTimeout(() => {
                    closeChallenge();
                }, 1500);
            }
        }

        function completeRealm(realm) {
            realms[realm].completed = true;
            completedRealms++;
            
            const realmElement = document.querySelector(`.realm-${realm}`);
            realmElement.classList.add('completed');
            document.getElementById(`${realm}-status`).textContent = "Concluído";
            document.getElementById(`${realm}-status`).style.color = "#70ff70";
            
            updateProgress();
            
            if (completedRealms === 4) {
                document.getElementById('completion-section').style.display = 'block';
            }
        }

        function updateProgress() {
            const progress = (completedRealms / 4) * 100;
            document.getElementById('progress-fill').style.width = `${progress}%`;
            document.getElementById('progress-text').textContent = completedRealms;
        }

        function closeChallenge() {
            document.getElementById('challenge-section').style.display = 'none';
            document.querySelector('.realms-container').style.opacity = '1';
        }
    </script>
</body>
</html>