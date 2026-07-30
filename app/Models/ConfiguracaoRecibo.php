<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nome_exibido', 'exibir_documento', 'exibir_telefone', 'exibir_endereco', 'exibir_logo',
    'mensagem_agradecimento', 'texto_rodape', 'termos_observacoes'
])]
class ConfiguracaoRecibo extends Model
{
    protected function casts(): array
    {
        return [
            'exibir_documento' => 'boolean',
            'exibir_telefone' => 'boolean',
            'exibir_endereco' => 'boolean',
            'exibir_logo' => 'boolean',
        ];
    }
}
