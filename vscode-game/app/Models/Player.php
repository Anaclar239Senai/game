<?php
// app/Models/Player.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'element',
        'class',
        'appearance',
        'current_phase',
        'completed_phases',
        'final_choice',
        'score'
    ];

    protected $casts = [
        'completed_phases' => 'array'
    ];

    // Relação com as fases (opcional)
    public function currentPhase()
    {
        return $this->belongsTo(Phase::class, 'current_phase', 'number');
    }
}