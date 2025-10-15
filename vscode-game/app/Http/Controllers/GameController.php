<?php
// app/Http/Controllers/GameController.php

namespace App\Http\Controllers;

use App\Models\Player;
use App\Models\Phase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    /**
     * Tela inicial do jogo
     */
    public function index()
    {
        return view('index');
    }

    /**
     * Tela de personalização do personagem
     */
    public function customization()
    {
        return view('customization');
    }

    /**
     * Criar novo jogador
     */
    public function createPlayer(Request $request)
    {
        // Validar dados
        $request->validate([
            'name' => 'required|string|max:50',
            'element' => 'required|in:fogo,agua,terra,ar',
            'class' => 'required|in:espadachim,mago,arqueiro,defensor',
            'appearance' => 'required|string'
        ]);

        try {
            // Criar jogador
            $player = Player::create([
                'name' => $request->name,
                'element' => $request->element,
                'class' => $request->class,
                'appearance' => $request->appearance,
                'current_phase' => 1,
                'score' => 0,
                'completed_phases' => json_encode([]),
                'final_choice' => null
            ]);

            // Salvar ID na sessão
            session(['player_id' => $player->id]);

            return redirect()->route('game.story');

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erro ao criar personagem: ' . $e->getMessage()]);
        }
    }

    /**
     * Tela de história
     */
    public function story()
    {
        // Verificar se jogador existe
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        // Verificar se jogador foi encontrado
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        return view('story', compact('player'));
    }

    /**
     * Tela de fase do jogo
     */
    public function phase($phaseNumber)
    {
        // Verificar se jogador existe
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        // Verificar se jogador foi encontrado
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        // Buscar fase
        $phase = Phase::where('number', $phaseNumber)->first();

        // Se fase não existe, voltar para início
        if (!$phase) {
            return redirect()->route('game.index')->withErrors(['error' => 'Fase não encontrada!']);
        }

        // Verificar se jogador pode acessar esta fase
        if ($player->current_phase < $phaseNumber) {
            return redirect()->route('game.phase', $player->current_phase)
                ->with('info', 'Você precisa completar as fases anteriores primeiro!');
        }

        // Views especiais para cada fase
        switch ($phaseNumber) {
            case 1:
                return view('phase1', compact('player', 'phase'));
            case 2:
                return view('phase2', compact('player', 'phase'));
            case 3:
                return view('phase3', compact('player', 'phase'));
            default:
                return view('phase', compact('player', 'phase'));
        }
    }

    /**
     * Completar fase e avançar - VERSÃO CORRIGIDA
     */
    public function completePhase(Request $request, $phaseNumber)
    {
        // Verificar se jogador existe
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        // Verificar se jogador foi encontrado
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        try {
            // Verificar se a fase existe
            $currentPhase = Phase::where('number', $phaseNumber)->first();
            if (!$currentPhase) {
                return redirect()->route('game.index')->withErrors(['error' => 'Fase inválida!']);
            }

            // Calcular pontuação baseada na fase
            $phaseScore = $phaseNumber * 100;
            
            // Bônus baseado no elemento do jogador
            $elementBonus = [
                'fogo' => 20,
                'agua' => 15,
                'terra' => 25,
                'ar' => 10
            ];

            $bonus = $elementBonus[$player->element] ?? 0;
            $totalScore = $phaseScore + $bonus;

            // ⭐⭐ CORREÇÃO: Se for fase 3, vai para final (fase 4), senão próxima fase
            if ($phaseNumber == 3) {
                $player->current_phase = 4; // Fase final
            } else {
                $player->current_phase = $phaseNumber + 1;
            }
            
            $player->score += $totalScore;
            
            // Adicionar fase às completadas
            $completed = json_decode($player->completed_phases, true) ?? [];
            if (!in_array($phaseNumber, $completed)) {
                $completed[] = $phaseNumber;
                $player->completed_phases = json_encode($completed);
            }
            
            $player->save();

            // Mensagem de sucesso
            $message = "Fase {$phaseNumber} concluída! +{$totalScore} pontos";

            // ⭐⭐ CORREÇÃO: Redirecionamento direto e simples
            if ($phaseNumber == 3) {
                // Após fase 3, vai para FINAL
                return redirect()
                    ->route('game.final')
                    ->with('success', $message . ' Prepare-se para a decisão final!');
            } else {
                // Para outras fases, vai para próxima fase
                return redirect()
                    ->route('game.phase', $phaseNumber + 1)
                    ->with('success', $message);
            }

        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'Erro ao completar fase: ' . $e->getMessage()]);
        }
    }

    /**
     * Tela de escolha final - VERSÃO CORRIGIDA
     */
    public function finalChoice()
    {
        // Verificar se jogador existe
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        // Verificar se jogador foi encontrado
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        // ⭐⭐ CORREÇÃO: Verificação simplificada
        // Se current_phase < 4, significa que não completou a fase 3
        if ($player->current_phase < 4) {
            return redirect()
                ->route('game.phase', 3)
                ->with('error', 'Complete a fase 3 primeiro!');
        }

        // ⭐⭐ CORREÇÃO: Carrega da pasta game/
        return view('game.final', compact('player'));
    }

    /**
     * Processar escolha final
     */
    public function makeFinalChoice(Request $request)
{
    // Validar escolha
    $request->validate([
        'choice' => 'required|in:sacrifice,balance,dominion'
    ]);

    // Verificar se jogador existe
    if (!session('player_id')) {
        return redirect()->route('game.index');
    }

    $player = Player::find(session('player_id'));
    
    // Verificar se jogador foi encontrado
    if (!$player) {
        session()->forget('player_id');
        return redirect()->route('game.index');
    }

    try {
        // Bônus baseado na escolha final
        $choiceBonus = [
            'sacrifice' => 1000,
            'balance' => 800,
            'dominion' => 600
        ];

        $bonus = $choiceBonus[$request->choice] ?? 500;

        // Salvar escolha final e dar bônus
        $player->final_choice = $request->choice;
        $player->score += $bonus;
        $player->save();

        return redirect()
            ->route('game.ending', ['choice' => $request->choice])
            ->with('success', "Escolha registrada! +{$bonus} pontos de bônus!");

    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'Erro ao processar escolha: ' . $e->getMessage()]);
    }
}

    /**
     * Tela de final do jogo
     */
    public function ending($choice)
    {
        // Verificar se jogador existe
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        // Verificar se jogador foi encontrado
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        // Verificar se a escolha é válida
        if (!in_array($choice, ['sacrifice', 'balance', 'dominion'])) {
            return redirect()->route('game.final');
        }

        // Mapear as escolhas para os finais
        $endings = [
            'sacrifice' => [
                'title' => 'O Sacrifício Eterno',
                'subtitle' => 'O preço da paz',
                'description' => 'Você escolheu o caminho do sacrifício. Com um último suspiro, você canaliza toda sua essência para selar o Vazio. Seu corpo se dissolve em partículas de luz que se espalham por Elarion, curando a terra e restaurando o equilíbrio. Os reinos elementais são salvos, e você se torna uma lenda - o Guardião que deu tudo por Elarion.',
                'quote' => '"Às vezes, a maior força está em saber quando se render pelo bem maior."',
                'image' => 'sacrifice'
            ],
            'balance' => [
                'title' => 'O Novo Equilíbrio',
                'subtitle' => 'A sabedoria da harmonia', 
                'description' => 'Você escolheu a sabedoria do equilíbrio. Com cuidado e precisão, você integra o Vazio aos elementos existentes. Elarion emerge mais forte do que nunca, com um quinto elemento: a Sombra, agora parte harmoniosa do todo. Você se torna o Primeiro Guardião da Nova Era, guiando Elarion em uma época de prosperidade sem precedentes.',
                'quote' => '"O verdadeiro poder não está na destruição, mas na transformação."',
                'image' => 'balance'
            ],
            'dominion' => [
                'title' => 'O Imperador de Elarion',
                'subtitle' => 'O peso da coroa',
                'description' => 'Você escolheu o poder. Ao absorver o Vazio, você se torna uma entidade de força incomparável. Os reinos se curvam perante seu poder. Você estabelece uma nova ordem, unificando todos os elementos sob seu domínio absoluto. Elarion entra em uma era de paz imposta, mas à custa da liberdade que tanto lutou para proteger.',
                'quote' => '"O poder absoluto corrompe absolutamente, mas quem pode dizer que a corrupção não é uma forma de ordem?"',
                'image' => 'dominion'
            ]
        ];

        $ending = $endings[$choice] ?? [
            'title' => 'Fim da Jornada',
            'subtitle' => 'O destino decidido',
            'description' => 'Sua jornada chegou ao fim. O destino de Elarion foi decidido.',
            'quote' => '"Toda jornada tem um fim, mas todo fim é um novo começo."',
            'image' => 'default'
        ];

        return view('ending', compact('player', 'choice', 'ending'));
    }

    /**
     * Continuar jogo (carregar progresso)
     */
    public function continueGame()
    {
        if (!session('player_id')) {
            return redirect()->route('game.index')->with('info', 'Nenhum jogo em andamento. Comece um novo jogo!');
        }

        $player = Player::find(session('player_id'));
        
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index')->with('info', 'Progresso não encontrado. Comece um novo jogo!');
        }

        // Se o jogo já foi finalizado, mostrar o final
        if ($player->final_choice) {
            return redirect()->route('game.ending', ['choice' => $player->final_choice]);
        }

        // Ir para a fase atual do jogador
        return redirect()->route('game.phase', $player->current_phase);
    }

    /**
     * Resetar progresso e começar novo jogo
     */
    public function newGame()
    {
        session()->forget('player_id');
        return redirect()->route('game.customization');
    }

    /**
     * Tela de estatísticas do jogador
     */
    public function stats()
    {
        if (!session('player_id')) {
            return redirect()->route('game.index');
        }

        $player = Player::find(session('player_id'));
        
        if (!$player) {
            session()->forget('player_id');
            return redirect()->route('game.index');
        }

        // Calcular estatísticas
        $totalPhases = Phase::count();
        $completedPhases = count(json_decode($player->completed_phases, true) ?? []);
        $progress = $totalPhases > 0 ? round(($completedPhases / $totalPhases) * 100) : 0;

        $stats = [
            'total_phases' => $totalPhases,
            'completed_phases' => $completedPhases,
            'progress_percentage' => $progress,
            'current_phase' => $player->current_phase,
            'total_score' => $player->score,
            'element' => $player->element,
            'class' => $player->class
        ];

        return view('stats', compact('player', 'stats'));
    }

    /**
     * Ranking de jogadores
     */
    public function ranking()
    {
        $topPlayers = Player::where('score', '>', 0)
            ->orderBy('score', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->limit(10)
            ->get();

        return view('ranking', compact('topPlayers'));
    }

    /**
     * Limpar sessão e voltar ao menu
     */
    public function clearSession()
    {
        $playerId = session('player_id');
        session()->forget('player_id');
        
        return redirect()
            ->route('game.index')
            ->with('info', $playerId ? 'Progresso salvo. Você pode continuar depois!' : 'Voltando ao menu...');
    }
}