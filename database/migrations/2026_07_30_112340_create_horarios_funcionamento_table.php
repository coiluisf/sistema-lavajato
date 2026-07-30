<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('horarios_funcionamento', function (Blueprint $table) {
            $table->id();

            // Dia da semana (0 = domingo, 6 = sábado)
            $table->unsignedTinyInteger('dia_semana')->unique();

            // Funcionamento
            $table->boolean('aberto')->default(true);
            $table->time('abre_as')->nullable();
            $table->time('fecha_as')->nullable();

            // Intervalo opcional
            $table->time('intervalo_inicio')->nullable();
            $table->time('intervalo_fim')->nullable();

            // Observações
            $table->text('observacao')->nullable();

            $table->timestamps();

            // Índices
            $table->index('dia_semana');
            $table->index('aberto');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horarios_funcionamento');
    }
};
