<?php

namespace Database\Seeders;

use App\Models\ConfiguracaoRecibo;
use App\Models\ConfiguracaoSistema;
use App\Models\HorarioFuncionamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        ConfiguracaoRecibo::firstOrCreate(['chave' => 'principal'], [
            'nome_exibido' => 'Recibo de Serviço',
            'exibir_documento' => true,
            'exibir_telefone' => true,
            'exibir_endereco' => true,
            'exibir_logo' => true,
            'mensagem_agradecimento' => 'Obrigado pela sua preferência!',
            'texto_rodape' => 'Volte sempre!',
            'termos_observacoes' => '',
        ]);

        ConfiguracaoSistema::firstOrCreate(['chave' => 'principal'], [
            'fuso_horario' => 'America/Sao_Paulo',
            'formato_data' => 'dd/mm/aaaa',
            'formato_hora' => '24h',
            'exibir_segundos' => false,
            'itens_por_pagina' => 15,
            'tema_visual' => 'light',
            'idioma' => 'pt_BR',
            'moeda' => 'BRL',
        ]);

        $dias = [
            ['dia_semana' => 0, 'aberto' => false],
            ['dia_semana' => 1, 'aberto' => true, 'abre_as' => '08:00', 'fecha_as' => '18:00'],
            ['dia_semana' => 2, 'aberto' => true, 'abre_as' => '08:00', 'fecha_as' => '18:00'],
            ['dia_semana' => 3, 'aberto' => true, 'abre_as' => '08:00', 'fecha_as' => '18:00'],
            ['dia_semana' => 4, 'aberto' => true, 'abre_as' => '08:00', 'fecha_as' => '18:00'],
            ['dia_semana' => 5, 'aberto' => true, 'abre_as' => '08:00', 'fecha_as' => '18:00'],
            ['dia_semana' => 6, 'aberto' => false],
        ];

        foreach ($dias as $dia) {
            HorarioFuncionamento::firstOrCreate(['dia_semana' => $dia['dia_semana']], $dia);
        }
    }
}
