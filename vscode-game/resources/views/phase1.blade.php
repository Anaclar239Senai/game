<!-- resources/views/phase1.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O Coração do Vazio - Fase 1</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0c0c2e, #1a1a3e);
            color: #e0e0ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .game-container {
            max-width: 800px;
            width: 100%;
            background: rgba(20, 20, 50, 0.8);
            border-radius: 15px;
            box-shadow: 0 0 30px rgba(0, 150, 255, 0.3);
            overflow: hidden;
            border: 1px solid #3a3a7a;
        }
        
        .game-header {
            background: linear-gradient(to right, #1a1a4e, #2a2a6e);
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #4a4a9a;
        }
        
        .game-title {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #70c8ff;
            text-shadow: 0 0 10px rgba(112, 200, 255, 0.7);
        }
        
        .game-subtitle {
            font-size: 1.2rem;
            color: #a0d0ff;
        }
        
        .game-content {
            padding: 30px;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        
        .story-section {
            background: rgba(30, 30, 70, 0.6);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #4a4a9a;
        }
        
        .story-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #70c8ff;
        }
        
        .story-text {
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .fragments-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-top: 10px;
        }
        
        .fragment {
            background: rgba(40, 40, 90, 0.7);
            border: 2px solid #5a5aaa;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .fragment:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(100, 150, 255, 0.4);
            border-color: #70c8ff;
        }
        
        .fragment.collected {
            background: rgba(40, 90, 40, 0.7);
            border-color: #70ff70;
        }
        
        .fragment-icon {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #70c8ff;
        }
        
        .fragment.collected .fragment-icon {
            color: #70ff70;
        }
        
        .fragment-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .fragment-status {
            font-size: 0.9rem;
            color: #a0a0d0;
        }
        
        .fragment.collected .fragment-status {
            color: #70ff70;
        }
        
        .portal-section {
            text-align: center;
            margin: 20px 0;
        }
        
        .portal {
            width: 200px;
            height: 200px;
            margin: 0 auto;
            background: radial-gradient(circle, #1a1a5a, #0a0a2a);
            border: 3px solid #4a4a9a;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }
        
        .portal-inner {
            width: 150px;
            height: 150px;
            background: radial-gradient(circle, #303080, #101040);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #a0d0ff;
            font-size: 1.2rem;
            text-align: center;
            padding: 10px;
        }
        
        .portal.active {
            border-color: #70c8ff;
            box-shadow: 0 0 30px rgba(112, 200, 255, 0.7);
            animation: pulse 2s infinite;
        }
        
        .portal.active .portal-inner {
            background: radial-gradient(circle, #5050c0, #202060);
            animation: swirl 3s infinite linear;
        }
        
        @keyframes pulse {
            0% { box-shadow: 0 0 30px rgba(112, 200, 255, 0.7); }
            50% { box-shadow: 0 0 50px rgba(112, 200, 255, 0.9); }
            100% { box-shadow: 0 0 30px rgba(112, 200, 255, 0.7); }
        }
        
        @keyframes swirl {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .controls {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        
        button {
            padding: 12px 25px;
            background: linear-gradient(to bottom, #4a4a9a, #3a3a7a);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 1px solid #5a5aaa;
        }
        
        button:hover {
            background: linear-gradient(to bottom, #5a5aaa, #4a4a9a);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(100, 150, 255, 0.4);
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
        }
        
        .reveal-section {
            background: rgba(30, 30, 70, 0.6);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #9a4a4a;
            margin-top: 20px;
            display: none;
        }
        
        .reveal-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: #ff7070;
        }
        
        .reveal-text {
            line-height: 1.6;
            font-size: 1.1rem;
        }
        
        .next-phase-btn {
            background: linear-gradient(to bottom, #9a4a4a, #7a3a3a);
            margin-top: 20px;
        }
        
        .next-phase-btn:hover {
            background: linear-gradient(to bottom, #aa5a5a, #8a4a4a);
        }
        
        .player-info {
            background: rgba(255, 255, 255, 0.1);
            padding: 1rem;
            border-radius: 8px;
            margin: 1rem 0;
            text-align: center;
            border-left: 4px solid #70c8ff;
        }
    </style>
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1 class="game-title">O Coração do Vazio</h1>
            <p class="game-subtitle">Fase 1 — Use os fragmentos para abrir o portal</p>
        </div>
        
        <div class="game-content">
            @if(isset($player))
            <div class="player-info">
                <h3>Guardião: {{ $player->name }}</h3>
                <p>Elemento: {{ ucfirst($player->element) }} | Classe: {{ ucfirst($player->class) }}</p>
                <p>Aparência: {{ $player->appearance }}</p>
            </div>
            @endif

            <div class="story-section">
                <h2 class="story-title">A Jornada Começa</h2>
                <p class="story-text">
                    Os reinos estão enfraquecendo. O Vazio consome tudo em seu caminho. 
                    Você deve reunir os fragmentos dos antigos guardiões para abrir o portal 
                    para o núcleo do Vazio e descobrir a verdade por trás de sua criação.
                </p>
            </div>
            
            <div class="story-section">
                <h2 class="story-title">Fragmentos dos Guardiões</h2>
                <p class="story-text">
                    Colete os quatro fragmentos dos guardiões caídos para ativar o portal:
                </p>
                
                <div class="fragments-container">
                    <div class="fragment" onclick="collectFragment(0)">
                        <div class="fragment-icon">🔥</div>
                        <div class="fragment-name">Fragmento de Fogo</div>
                        <div class="fragment-status" id="fragment-0-status">Não coletado</div>
                    </div>
                    
                    <div class="fragment" onclick="collectFragment(1)">
                        <div class="fragment-icon">💧</div>
                        <div class="fragment-name">Fragmento de Água</div>
                        <div class="fragment-status" id="fragment-1-status">Não coletado</div>
                    </div>
                    
                    <div class="fragment" onclick="collectFragment(2)">
                        <div class="fragment-icon">🌪️</div>
                        <div class="fragment-name">Fragmento de Vento</div>
                        <div class="fragment-status" id="fragment-2-status">Não coletado</div>
                    </div>
                    
                    <div class="fragment" onclick="collectFragment(3)">
                        <div class="fragment-icon">🌍</div>
                        <div class="fragment-name">Fragmento de Terra</div>
                        <div class="fragment-status" id="fragment-3-status">Não coletado</div>
                    </div>
                </div>
            </div>
            
            <div class="portal-section">
                <h2 class="story-title">Portal para o Núcleo</h2>
                <div class="portal" id="portal">
                    <div class="portal-inner">
                        Portal Inativo<br>
                        Fragmentos: <span id="fragment-count">0</span>/4
                    </div>
                </div>
                
                <div class="controls">
                    <button id="activate-portal" onclick="activatePortal()" disabled>Ativar Portal</button>
                    <button id="enter-portal" onclick="enterPortal()" disabled>Entrar no Portal</button>
                </div>
            </div>
            
            <div class="reveal-section" id="reveal">
                <h2 class="reveal-title">A Verdade Revelada</h2>
                <p class="reveal-text">
                    Ao entrar no núcleo do Vazio, você descobre a chocante verdade: 
                    O Vazio não é uma força natural, mas foi criado por um antigo Guardião 
                    que traiu seus companheiros. Movido por ambição desmedida, ele criou 
                    esta força consumidora para obter poder absoluto, mas perdeu o controle 
                    sobre sua criação. Agora, o Vazio ameaça devorar todos os reinos.
                </p>
                <p class="reveal-text">
                    Você é a última esperança para deter esta força e restaurar o equilíbrio.
                </p>
                
                <div class="controls">
                    <form action="{{ route('game.complete-phase', 1) }}" method="POST">
                        @csrf
                        <button type="submit" class="next-phase-btn">Ir para a Próxima Fase</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const fragments = [false, false, false, false];
        let portalActive = false;
        let portalEntered = false;
        
        function collectFragment(index) {
            if (!fragments[index]) {
                fragments[index] = true;
                const fragmentElement = document.querySelectorAll('.fragment')[index];
                fragmentElement.classList.add('collected');
                document.getElementById(`fragment-${index}-status`).textContent = "Coletado";
                document.getElementById(`fragment-${index}-status`).style.color = "#70ff70";
                
                // Atualizar contagem
                const collectedCount = fragments.filter(f => f).length;
                document.getElementById('fragment-count').textContent = collectedCount;
                
                // Verificar se todos os fragmentos foram coletados
                if (collectedCount === 4) {
                    document.getElementById('activate-portal').disabled = false;
                }
            }
        }
        
        function activatePortal() {
            if (fragments.every(f => f)) {
                portalActive = true;
                document.getElementById('portal').classList.add('active');
                document.getElementById('enter-portal').disabled = false;
                document.getElementById('activate-portal').disabled = true;
                
                document.querySelector('.portal-inner').innerHTML = 
                    "Portal Ativado!<br>Pronto para Entrar";
            }
        }
        
        function enterPortal() {
            if (portalActive) {
                portalEntered = true;
                document.getElementById('reveal').style.display = 'block';
                document.getElementById('enter-portal').disabled = true;
                
                // Rolar para a seção de revelação
                document.getElementById('reveal').scrollIntoView({ behavior: 'smooth' });
            }
        }
    </script>
</body>
</html>