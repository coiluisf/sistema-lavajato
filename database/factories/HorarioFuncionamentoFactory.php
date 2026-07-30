<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class HorarioFuncionamentoFactory extends Factory
{
    public function definition(): array
    {
        $diaSemana = $this->faker->numberBetween(0, 6);
        $aberto = $diaSemana >= 1 && $diaSemana <= 5;

        return [
            'dia_semana' => $diaSemana,
            'aberto' => $aberto,
            'abre_as' => $aberto ? '08:00' : null,
            'fecha_as' => $aberto ? '18:00' : null,
            'intervalo_inicio' => null,
            'intervalo_fim' => null,
            'observacao' => null,
        ];
    }
}
