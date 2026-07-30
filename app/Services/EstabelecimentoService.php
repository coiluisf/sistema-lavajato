<?php

namespace App\Services;

use App\Models\ConfiguracaoRecibo;
use App\Models\ConfiguracaoSistema;
use App\Models\Estabelecimento;
use Illuminate\Support\Facades\Cache;

class EstabelecimentoService
{
    private const CACHE_KEY = 'estabelecimento_principal';

    private const CACHE_TTL = 3600; // 1 hora

    public function obter(): Estabelecimento
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $est = Estabelecimento::principal();

            if (! $est) {
                return $this->criarPrincipal();
            }

            return $est;
        });
    }

    public function atualizar(array $dados): Estabelecimento
    {
        $est = $this->obter();
        $est->update($dados);

        $this->invalidarCache();

        return $est;
    }

    public function configuracoes(): ConfiguracaoSistema
    {
        $config = ConfiguracaoSistema::first();

        if (! $config) {
            $config = ConfiguracaoSistema::create(ConfiguracaoSistema::padrao()->toArray());
        }

        return $config;
    }

    public function recibos(): ConfiguracaoRecibo
    {
        $config = ConfiguracaoRecibo::first();

        if (! $config) {
            $config = ConfiguracaoRecibo::create([
                'exibir_documento' => true,
                'exibir_telefone' => true,
                'exibir_endereco' => true,
                'exibir_logo' => true,
            ]);
        }

        return $config;
    }

    public function invalidarCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    private function criarPrincipal(): Estabelecimento
    {
        return Estabelecimento::create([
            'chave' => 'principal',
            'nome_fantasia' => 'Sistema Lava Jato',
            'ativo' => true,
        ]);
    }

    public function temConfiguracao(): bool
    {
        $est = Estabelecimento::where('chave', 'principal')->first();

        return $est && (
            $est->razao_social ||
            $est->documento ||
            $est->logradouro ||
            $est->telefone
        );
    }
}
