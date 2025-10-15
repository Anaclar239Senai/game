<!-- resources/views/phase3.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>O Confronto Final - Fase 3</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #1a0a2a, #2d1a3a);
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
            background: rgba(30, 15, 45, 0.9);
            border-radius: 15px;
            box-shadow: 0 0 40px rgba(138, 43, 226, 0.5);
            overflow: hidden;
            border: 2px solid #6a0dad;
        }
        
        .game-header {
            background: linear-gradient(to right, #2d1a3a, #4a2a5a);
            padding: 25px;
            text-align: center;
            border-bottom: 3px solid #8a2be2;
        }
        
        .game-title {
            font-size: 2.8rem;
            margin-bottom: 10px;
            color: #9370db;
            text-shadow: 0 0 15px rgba(147, 112, 219, 0.8);
        }
        
        .game-subtitle {
            font-size: 1.3rem;
            color: #d8bfd8;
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
            border-left: 5px solid #9370db;
            margin-bottom: 20px;
        }
        
        .story-section {
            background: rgba(50, 25, 75, 0.7);
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #8a2be2;
        }
        
        .story-title {
            font-size: 1.6rem;
            margin-bottom: 15px;
            color: #9370db;
            text-align: center;
        }
        
        .story-text {
            line-height: 1.7;
            font-size: 1.15rem;
            text-align: justify;
        }
        
        .battle-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-top: 20px;
        }
        
        .combatant {
            background: rgba(60, 30, 90, 0.8);
            border: 3px solid;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .player-side { border-color: #4a90e2; }
        .enemy-side { border-color: #8b0000; }
        
        .combatant-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        .player-side .combatant-icon { color: #4a90e2; }
        .enemy-side .combatant-icon { color: #8b0000; }
        
        .combatant-name {
            font-size: 1.8rem;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .health-bar {
            width: 100%;
            height: 25px;
            background: rgba(40, 40, 40, 0.8);
            border-radius: 12px;
            margin: 15px 0;
            overflow: hidden;
            position: relative;
        }
        
        .health-fill {
            height: 100%;
            border-radius: 12px;
            transition: width 0.5s ease;
        }
        
        .player-health { background: linear-gradient(to right, #32cd32, #228b22); }
        .enemy-health { background: linear-gradient(to right, #ff4500, #8b0000); }
        
        .health-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-weight: bold;
            color: white;
            text-shadow: 1px 1px 2px black;
        }
        
        .abilities-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }
        
        .ability {
            background: rgba(70, 50, 100, 0.8);
            border: 2px solid #9370db;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .ability:hover {
            background: rgba(90, 70, 120, 0.9);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(147, 112, 219, 0.4);
        }
        
        .ability:disabled {
            background: rgba(50, 40, 70, 0.6);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            opacity: 0.6;
        }
        
        .ability-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .ability-name {
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .ability-cost {
            font-size: 0.9rem;
            color: #d8bfd8;
        }
        
        .battle-log {
            background: rgba(40, 20, 60, 0.8);
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #9370db;
            margin-top: 20px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .log-title {
            font-size: 1.4rem;
            margin-bottom: 15px;
            color: #9370db;
            text-align: center;
        }
        
        .log-message {
            padding: 8px;
            margin: 5px 0;
            border-radius: 5px;
            animation: fadeIn 0.5s ease;
        }
        
        .player-message { background: rgba(74, 144, 226, 0.2); }
        .enemy-message { background: rgba(139, 0, 0, 0.2); }
        .system-message { background: rgba(147, 112, 219, 0.2); text-align: center; font-style: italic; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .victory-section {
            background: rgba(40, 80, 40, 0.9);
            padding: 30px;
            border-radius: 15px;
            border-left: 5px solid #32cd32;
            margin-top: 20px;
            text-align: center;
            display: none;
        }
        
        .victory-title {
            font-size: 2.5rem;
            margin-bottom: 20px;
            color: #32cd32;
            text-shadow: 0 0 10px rgba(50, 205, 50, 0.5);
        }
        
        .victory-text {
            line-height: 1.7;
            font-size: 1.2rem;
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
            background: linear-gradient(to bottom, #6a5acd, #5a4abc);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #7a6adc;
            font-weight: bold;
        }
        
        button:hover {
            background: linear-gradient(to bottom, #7a6adc, #6a5acd);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(106, 90, 205, 0.4);
        }
        
        button:active {
            transform: translateY(1px);
        }
        
        button:disabled {
            background: linear-gradient(to bottom, #4a4a6a, #3a3a5a);
            color: #9090b0;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
            border-color: #5a5a7a;
        }
        
        .next-phase-btn {
            background: linear-gradient(to bottom, #32cd32, #228b22);
            border-color: #52ed52;
            color: #003300;
        }
        
        .next-phase-btn:hover {
            background: linear-gradient(to bottom, #52ed52, #32cd32);
        }
        
        .damage-animation {
            animation: damageFlash 0.5s ease;
        }
        
        @keyframes damageFlash {
            0%, 100% { background-color: transparent; }
            50% { background-color: rgba(255, 0, 0, 0.3); }
        }
        
        .heal-animation {
            animation: healFlash 0.5s ease;
        }
        
        @keyframes healFlash {
            0%, 100% { background-color: transparent; }
            50% { background-color: rgba(0, 255, 0, 0.3); }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1 class="game-title">O Confronto Final</h1>
            <p class="game-subtitle">Fase 3 — A Batalha Decisiva pelo Destino de Elarion</p>
        </div>
        
        <div class="game-content">
            @if(isset($player))
            <div class="player-info">
                <h3>Guardião: {{ $player->name }}</h3>
                <p>Elemento: {{ ucfirst($player->element) }} | Classe: {{ ucfirst($player->class) }} | Pontuação: {{ $player->score }}</p>
            </div>
            @endif

            <div class="story-section">
                <h2 class="story-title">O Epicentro do Vazio</h2>
                <p class="story-text">
                    Você chegou ao coração da escuridão. O antigo Guardião traidor, agora completamente fundido 
                    com o Vazio, aguarda sua chegada. Esta é a batalha pela qual você se preparou desde o início. 
                    Tudo o que você aprendeu, todas as relíquias que coletou e todo o poder que acumulado serão 
                    testados aqui. O destino de Elarion depende de sua coragem e sabedoria nesta batalha final.
                </p>
            </div>
            
            <div class="battle-container">
                <!-- Jogador -->
                <div class="combatant player-side">
                    <div class="combatant-icon" id="player-icon">
                        @if(isset($player))
                            @if($player->element == 'fogo') 🔥
                            @elseif($player->element == 'agua') 💧
                            @elseif($player->element == 'terra') 🌍
                            @elseif($player->element == 'ar') 🌪️
                            @endif
                        @endif
                    </div>
                    <div class="combatant-name" id="player-name">
                        {{ $player->name ?? 'Guardião' }}
                    </div>
                    <div class="health-bar">
                        <div class="health-fill player-health" id="player-health" style="width: 100%"></div>
                        <div class="health-text" id="player-health-text">100/100</div>
                    </div>
                    
                    <div class="abilities-container">
                        <div class="ability" onclick="useAbility('attack')">
                            <div class="ability-icon">⚔️</div>
                            <div class="ability-name">Ataque Elemental</div>
                            <div class="ability-cost">Energia: 10</div>
                        </div>
                        <div class="ability" onclick="useAbility('heal')">
                            <div class="ability-icon">✨</div>
                            <div class="ability-name">Cura das Relíquias</div>
                            <div class="ability-cost">Energia: 20</div>
                        </div>
                        <div class="ability" onclick="useAbility('special')">
                            <div class="ability-icon">💫</div>
                            <div class="ability-name">Poder Supremo</div>
                            <div class="ability-cost">Energia: 30</div>
                        </div>
                        <div class="ability" onclick="useAbility('defend')">
                            <div class="ability-icon">🛡️</div>
                            <div class="ability-name">Proteção Elemental</div>
                            <div class="ability-cost">Energia: 15</div>
                        </div>
                    </div>
                </div>
                
                <!-- Inimigo -->
                <div class="combatant enemy-side">
                    <div class="combatant-icon">🌑</div>
                    <div class="combatant-name">O Vazio Corrompido</div>
                    <div class="health-bar">
                        <div class="health-fill enemy-health" id="enemy-health" style="width: 100%"></div>
                        <div class="health-text" id="enemy-health-text">80/80</div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <strong>Habilidades:</strong>
                        <p style="margin-top: 10px; font-size: 0.9rem;">
                            • Consumo da Escuridão<br>
                            • Corrupção Elemental<br>
                            • Vácuo Devorador
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="battle-log">
                <div class="log-title">Registro de Batalha</div>
                <div id="battle-log-content">
                    <div class="log-message system-message">
                        A batalha começa! O Vazio encara você com ódio ancestral...
                    </div>
                </div>
            </div>
            
            <div class="victory-section" id="victory-section">
                <h2 class="victory-title">🎉 Vitória! O Vazio foi Derrotado!</h2>
                <p class="victory-text">
                    Com um último golpe de determinação e poder, você derrota o Vazio Corrompido. 
                    A escuridão se dissipa, revelando os reinos elementais começando a se curar. 
                    O antigo Guardião traidor é finalmente redimido em seus momentos finais, 
                    pedindo perdão por sua ambição desmedida.
                </p>
                <p class="victory-text">
                    Agora, com o Vazio contido, você deve tomar a decisão mais importante 
                    de sua jornada: o que fazer com o poder que resta?
                </p>
                <div class="controls">
                    <form action="{{ route('game.complete-phase', 3) }}" method="POST">
                        @csrf
                        <button type="submit" class="next-phase-btn">Tomar a Decisão Final</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Estado da batalha - VAIZIO MAIS FÁCIL
        const battleState = {
            player: {
                health: 100,
                maxHealth: 100,
                energy: 100,
                maxEnergy: 100,
                isDefending: false
            },
            enemy: {
                health: 80,        // ANTES: 150
                maxHealth: 80      // ANTES: 150
            },
            turn: 'player',
            gameOver: false
        };

        // Habilidades do jogador
        const abilities = {
            attack: {
                name: "Ataque Elemental",
                cost: 10,
                effect: (isDefending) => {
                    const baseDamage = 15 + Math.floor(Math.random() * 10);
                    const damage = isDefending ? Math.floor(baseDamage * 0.5) : baseDamage;
                    battleState.enemy.health = Math.max(0, battleState.enemy.health - damage);
                    addLogMessage(`Você ataca com poder elemental causando ${damage} de dano!`, 'player');
                    return damage;
                }
            },
            heal: {
                name: "Cura das Relíquias", 
                cost: 20,
                effect: () => {
                    const heal = 25 + Math.floor(Math.random() * 15);
                    battleState.player.health = Math.min(battleState.player.maxHealth, battleState.player.health + heal);
                    addLogMessage(`Você invoca as relíquias e cura ${heal} de vida!`, 'player');
                    document.getElementById('player-health').parentElement.classList.add('heal-animation');
                    setTimeout(() => {
                        document.getElementById('player-health').parentElement.classList.remove('heal-animation');
                    }, 500);
                    return heal;
                }
            },
            special: {
                name: "Poder Supremo",
                cost: 30,
                effect: (isDefending) => {
                    const damage = 30 + Math.floor(Math.random() * 20);
                    battleState.enemy.health = Math.max(0, battleState.enemy.health - damage);
                    addLogMessage(`PODER SUPREMO! Você causa ${damage} de dano devastador!`, 'player');
                    return damage;
                }
            },
            defend: {
                name: "Proteção Elemental",
                cost: 15,
                effect: () => {
                    battleState.player.isDefending = true;
                    addLogMessage("Você assume posição defensiva! Dano recebido reduzido!", 'player');
                    return 0;
                }
            }
        };

        // Inimigo ataca - DANO REDUZIDO
        function enemyAttack() {
            if (battleState.gameOver) return;

            const attacks = [
                { name: "Consumo da Escuridão", damage: 8 + Math.floor(Math.random() * 12) },   // REDUZIDO
                { name: "Corrupção Elemental", damage: 12 + Math.floor(Math.random() * 8) },    // REDUZIDO  
                { name: "Vácuo Devorador", damage: 15 + Math.floor(Math.random() * 5) }         // REDUZIDO
            ];

            const attack = attacks[Math.floor(Math.random() * attacks.length)];
            let finalDamage = attack.damage;
            
            if (battleState.player.isDefending) {
                finalDamage = Math.floor(finalDamage * 0.5);
                battleState.player.isDefending = false;
            }

            battleState.player.health = Math.max(0, battleState.player.health - finalDamage);
            
            addLogMessage(`O Vazio usa ${attack.name} causando ${finalDamage} de dano!`, 'enemy');
            document.getElementById('player-health').parentElement.classList.add('damage-animation');
            
            setTimeout(() => {
                document.getElementById('player-health').parentElement.classList.remove('damage-animation');
                updateUI();
                checkBattleEnd();
                battleState.turn = 'player';
            }, 1000);
        }

        // Jogador usa habilidade
        function useAbility(abilityKey) {
            if (battleState.turn !== 'player' || battleState.gameOver) return;
            
            const ability = abilities[abilityKey];
            
            if (battleState.player.energy < ability.cost) {
                addLogMessage("Energia insuficiente!", 'system');
                return;
            }

            // Usar habilidade
            battleState.player.energy -= ability.cost;
            ability.effect(battleState.player.isDefending);
            
            // Atualizar UI
            updateUI();
            
            // Verificar se inimigo morreu
            if (battleState.enemy.health <= 0) {
                battleState.enemy.health = 0;
                endBattle(true);
                return;
            }

            // Passar turno para inimigo
            battleState.turn = 'enemy';
            addLogMessage("O Vazio prepara seu próximo ataque...", 'system');
            
            setTimeout(() => {
                enemyAttack();
            }, 1500);
        }

        // Atualizar interface
        function updateUI() {
            // Atualizar saúde do jogador
            const playerHealthPercent = (battleState.player.health / battleState.player.maxHealth) * 100;
            document.getElementById('player-health').style.width = `${playerHealthPercent}%`;
            document.getElementById('player-health-text').textContent = 
                `${battleState.player.health}/${battleState.player.maxHealth}`;

            // Atualizar saúde do inimigo
            const enemyHealthPercent = (battleState.enemy.health / battleState.enemy.maxHealth) * 100;
            document.getElementById('enemy-health').style.width = `${enemyHealthPercent}%`;
            document.getElementById('enemy-health-text').textContent = 
                `${battleState.enemy.health}/${battleState.enemy.maxHealth}`;

            // Atualizar energia (simplificado)
            document.querySelectorAll('.ability').forEach(ability => {
                const abilityKey = ability.onclick.toString().match(/useAbility\('(\w+)'\)/)[1];
                if (battleState.player.energy < abilities[abilityKey].cost) {
                    ability.disabled = true;
                    ability.style.pointerEvents = 'none';
                } else {
                    ability.disabled = false;
                    ability.style.pointerEvents = 'auto';
                }
            });
        }

        // Adicionar mensagem ao log
        function addLogMessage(message, type) {
            const logContent = document.getElementById('battle-log-content');
            const messageElement = document.createElement('div');
            messageElement.className = `log-message ${type}-message`;
            messageElement.textContent = message;
            logContent.appendChild(messageElement);
            logContent.scrollTop = logContent.scrollHeight;
        }

        // Verificar fim da batalha
        function checkBattleEnd() {
            if (battleState.player.health <= 0) {
                endBattle(false);
            }
        }

        // Finalizar batalha
        function endBattle(playerWon) {
            battleState.gameOver = true;
            
            if (playerWon) {
                addLogMessage("🎉 O Vazio foi derrotado! A paz retorna a Elarion!", 'system');
                setTimeout(() => {
                    document.getElementById('victory-section').style.display = 'block';
                    document.getElementById('victory-section').scrollIntoView({ behavior: 'smooth' });
                }, 2000);
            } else {
                addLogMessage("💀 Você foi derrotado... O Vazio consome tudo...", 'system');
                setTimeout(() => {
                    if (confirm('Você foi derrotado. Tentar novamente?')) {
                        location.reload();
                    }
                }, 2000);
            }
        }

        // Inicializar batalha
        updateUI();
    </script>
</body>
</html>