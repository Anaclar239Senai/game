<?php
// database/seeders/PhaseSeeder.php

namespace Database\Seeders;

use App\Models\Phase;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PhaseSeeder extends Seeder
{
    public function run()
    {
        // Limpar tabela primeiro
        Phase::truncate();

        $phases = [
            [
                'number' => 1,
                'title' => 'O Coração do Vazio',
                'description' => "Os reinos estão enfraquecendo. O Vazio consome tudo em seu caminho. Você deve reunir os fragmentos dos antigos guardiões para abrir o portal para o núcleo do Vazio e descobrir a verdade por trás de sua criação.",
                'background_class' => 'phase-1',
                'next_phase_route' => 'game.phase.2',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'number' => 2,
                'title' => 'A Jornada Elemental',
                'description' => "Agora que você descobriu a verdade sobre o Vazio, deve viajar pelos quatro reinos elementais para recuperar as relíquias sagradas. Cada reino guarda um artefato de poder imenso que será crucial para enfrentar a fonte da corrupção.\n\nSua jornada o levará através dos campos de lava do Reino do Fogo, as profundezas do Oceano Eternal, os picos montanhosos do Domínio da Terra e os céus tempestuosos do Reino dos Ventos.",
                'background_class' => 'phase-2',
                'next_phase_route' => 'game.phase.3',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'number' => 3,
                'title' => 'O Confronto Final',
                'description' => "Com as relíquias elementais em posse, você chegou ao epicentro do Vazio. O antigo Guardião traidor aguarda, tendo se fundido completamente com a escuridão que criou.\n\nEsta será a batalha mais difícil de sua vida. Tudo o que você aprendeu, todas as alianças que fez e todo o poder que acumulou serão testados aqui. O destino de Elarion depende de sua coragem e sabedoria.",
                'background_class' => 'phase-3',
                'next_phase_route' => 'game.final',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        // Inserir usando insert para evitar problemas com timestamps
        DB::table('phases')->insert($phases);
    }
}