<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HorarioFuncionamento extends Model
{
    use HasFactory;

    protected $table = 'horarios_funcionamento';

    protected $fillable = [
        'dia_semana', 'aberto', 'abre_as', 'fecha_as',
        'intervalo_inicio', 'intervalo_fim', 'observacao',
    ];

    protected function casts(): array
    {
        return [
            'aberto' => 'boolean',
            'abre_as' => 'datetime:H:i',
            'fecha_as' => 'datetime:H:i',
            'intervalo_inicio' => 'datetime:H:i',
            'intervalo_fim' => 'datetime:H:i',
        ];
    }

    protected $dates = ['abre_as', 'fecha_as', 'intervalo_inicio', 'intervalo_fim'];

    private static array $dias = [
        0 => 'Domingo',
        1 => 'Segunda-feira',
        2 => 'Terça-feira',
        3 => 'Quarta-feira',
        4 => 'Quinta-feira',
        5 => 'Sexta-feira',
        6 => 'Sábado',
    ];

    public function getDiaNomeAttribute(): string
    {
        return self::$dias[$this->dia_semana] ?? 'Desconhecido';
    }

    public static function diasSemana(): array
    {
        return self::$dias;
    }
}
