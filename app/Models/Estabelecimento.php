<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'chave', 'nome_fantasia', 'razao_social', 'tipo_documento', 'documento',
    'inscricao_estadual', 'inscricao_municipal', 'responsavel', 'inicio_atividades', 'descricao',
    'cep', 'logradouro', 'numero', 'complemento', 'bairro', 'cidade', 'estado', 'referencia',
    'telefone', 'whatsapp', 'email', 'site', 'instagram', 'facebook', 'texto_atendimento',
    'logo_path', 'favicon_path', 'cor_primaria', 'cor_secundaria', 'cor_destaque',
    'exibir_nome_com_logo', 'ativo'
])]
class Estabelecimento extends Model
{
    use HasFactory;
    protected function casts(): array
    {
        return [
            'inicio_atividades' => 'date',
            'exibir_nome_com_logo' => 'boolean',
            'ativo' => 'boolean',
        ];
    }

    public function horarios()
    {
        return $this->hasMany(HorarioFuncionamento::class);
    }

    public static function principal()
    {
        return self::where('chave', 'principal')->first();
    }

    public function getDocumentoFormatadoAttribute(): ?string
    {
        if (! $this->documento) {
            return null;
        }

        return match ($this->tipo_documento) {
            'cpf' => preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $this->documento),
            'cnpj' => preg_replace('/(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})/', '$1.$2.$3/$4-$5', $this->documento),
            default => $this->documento,
        };
    }

    public function getCepFormatadoAttribute(): ?string
    {
        if (! $this->cep) {
            return null;
        }

        return preg_replace('/(\d{5})(\d{3})/', '$1-$2', $this->cep);
    }

    public function getTelefoneFormatadoAttribute(): ?string
    {
        if (! $this->telefone) {
            return null;
        }

        return preg_replace('/(\d{2})(\d{4,5})(\d{4})/', '($1) $2-$3', $this->telefone);
    }

    public function getInstagramUrlAttribute(): ?string
    {
        if (! $this->instagram) {
            return null;
        }

        if (str_starts_with($this->instagram, 'http')) {
            return $this->instagram;
        }

        return 'https://instagram.com/' . ltrim($this->instagram, '@');
    }
}
