<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracaoSistema extends Model
{
    protected $table = 'configuracoes_sistema';

    protected $fillable = [
        'fuso_horario', 'formato_data', 'formato_hora', 'exibir_segundos',
        'itens_por_pagina', 'tema_visual', 'idioma', 'moeda',
    ];

    protected function casts(): array
    {
        return [
            'exibir_segundos' => 'boolean',
            'itens_por_pagina' => 'integer',
        ];
    }

    public static function padrao(): self
    {
        return new self([
            'fuso_horario' => 'America/Sao_Paulo',
            'formato_data' => 'dd/mm/aaaa',
            'formato_hora' => '24h',
            'exibir_segundos' => false,
            'itens_por_pagina' => 15,
            'tema_visual' => 'light',
            'idioma' => 'pt_BR',
            'moeda' => 'BRL',
        ]);
    }
}
