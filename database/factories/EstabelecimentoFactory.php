<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EstabelecimentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'chave' => 'principal',
            'nome_fantasia' => $this->faker->company(),
            'razao_social' => $this->faker->company(),
            'tipo_documento' => $this->faker->randomElement(['cpf', 'cnpj']),
            'documento' => $this->faker->numberBetween(10000000000000, 99999999999999),
            'inscricao_estadual' => $this->faker->numberBetween(100000000000000, 999999999999999),
            'inscricao_municipal' => $this->faker->numberBetween(1000000, 9999999),
            'responsavel' => $this->faker->name(),
            'inicio_atividades' => $this->faker->date(),
            'descricao' => $this->faker->paragraph(),
            'cep' => $this->faker->postcode(),
            'logradouro' => $this->faker->streetName(),
            'numero' => $this->faker->buildingNumber(),
            'complemento' => $this->faker->optional()->secondaryAddress(),
            'bairro' => $this->faker->citySuffix(),
            'cidade' => $this->faker->city(),
            'estado' => $this->faker->stateAbbr(),
            'referencia' => $this->faker->optional()->text(100),
            'telefone' => $this->faker->phoneNumber(),
            'whatsapp' => $this->faker->phoneNumber(),
            'email' => $this->faker->email(),
            'site' => $this->faker->optional()->url(),
            'instagram' => $this->faker->optional()->userName(),
            'facebook' => $this->faker->optional()->url(),
            'texto_atendimento' => $this->faker->optional()->paragraph(),
            'logo_path' => null,
            'favicon_path' => null,
            'cor_primaria' => '#3b82f6',
            'cor_secundaria' => '#10b981',
            'cor_destaque' => '#f59e0b',
            'exibir_nome_com_logo' => $this->faker->boolean(),
            'ativo' => true,
        ];
    }
}
