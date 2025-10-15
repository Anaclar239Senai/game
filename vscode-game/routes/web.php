<?php
// routes/web.php

use App\Http\Controllers\GameController;
use Illuminate\Support\Facades\Route;

// === ROTAS PÚBLICAS (acesso livre) ===
Route::get('/', [GameController::class, 'index'])->name('game.index');
Route::get('/ranking', [GameController::class, 'ranking'])->name('game.ranking');

// === ROTAS DE GERENCIAMENTO DE JOGO ===
Route::get('/continue', [GameController::class, 'continueGame'])->name('game.continue');
Route::get('/new-game', [GameController::class, 'newGame'])->name('game.new');
Route::get('/clear-session', [GameController::class, 'clearSession'])->name('game.clear-session');

// === ROTAS DE PROGRESSO DO JOGO ===

// Criação do Personagem
Route::get('/customization', [GameController::class, 'customization'])->name('game.customization');
Route::post('/create-player', [GameController::class, 'createPlayer'])->name('game.create-player');

// História
Route::get('/story', [GameController::class, 'story'])->name('game.story');

// Sistema de Fases
Route::get('/phase/{phaseNumber}', [GameController::class, 'phase'])->name('game.phase');
Route::post('/complete-phase/{phaseNumber}', [GameController::class, 'completePhase'])->name('game.complete-phase');

// Final do Jogo
Route::get('/final', [GameController::class, 'finalChoice'])->name('game.final');
Route::post('/make-choice', [GameController::class, 'makeFinalChoice'])->name('game.make-choice');
Route::get('/ending/{choice}', [GameController::class, 'ending'])->name('game.ending');

// Estatísticas
Route::get('/stats', [GameController::class, 'stats'])->name('game.stats');

// === ROTA DE FALLBACK (para páginas não encontradas) ===
Route::fallback(function () {
    return redirect()->route('game.index')->with('error', 'Página não encontrada!');
});