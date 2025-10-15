<!-- resources/views/game/phase.blade.php -->
@extends('layouts.game')

@section('content')
<div class="phase-screen phase-{{ $phase->number }}" id="tela-fase{{ $phase->number }}">
    <div class="phase-content">
        <h2>Fase {{ $phase->number }}: {{ $phase->title }}</h2>
        <div class="phase-text">
            {!! nl2br(e($phase->description)) !!}
        </div>
        
        @if($player)
        <div class="player-info">
            <strong>{{ $player->name }}</strong> - 
            {{ ucfirst($player->element) }} | 
            {{ ucfirst($player->class) }}
        </div>
        @endif

        <div class="phase-buttons">
            @if($phase->number < 4)
                <form action="{{ route('game.complete-phase', $phase->number) }}" method="POST">
                    @csrf
                    <button type="submit" class="phase-btn">
                        @if($phase->number == 1)
                            Enfrentar a Criatura Corrompida
                        @elseif($phase->number == 2)
                            Levar luz da esperança
                        @else
                            Viajar pelos reinos
                        @endif
                    </button>
                </form>
            @else
                <a href="{{ route('game.final') }}" class="phase-btn">Tomar a Decisão Final</a>
            @endif
            
            <a href="{{ route('game.index') }}" class="custom-back-btn">⬅ Voltar ao Menu</a>
        </div>
    </div>
</div>

<style>
.phase-1 { background: linear-gradient(135deg, #8B0000, #FF4500); }
.phase-2 { background: linear-gradient(135deg, #1E90FF, #00BFFF); }
.phase-3 { background: linear-gradient(135deg, #228B22, #32CD32); }
.phase-4 { background: linear-gradient(135deg, #4B0082, #8A2BE2); }

.phase-screen {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
}

.phase-content {
    background: rgba(0, 0, 0, 0.8);
    padding: 2rem;
    border-radius: 10px;
    max-width: 600px;
    text-align: center;
}

.phase-btn {
    background: #007acc;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    margin: 10px;
}

.custom-back-btn {
    background: #666;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    display: inline-block;
    margin: 10px;
}

.player-info {
    background: rgba(255,255,255,0.1);
    padding: 10px;
    border-radius: 5px;
    margin: 15px 0;
}
</style>
@endsection