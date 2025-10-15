<?php
// app/Models/Phase.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phase extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'title',
        'description',
        'background_class',
        'next_phase_route'
    ];

    // Se quiser usar chave primária diferente
    protected $primaryKey = 'number';
    public $incrementing = false;
}