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
        Schema::create('configuracoes_sistema', function (Blueprint $table) {
            $table->id();

            // Localização
            $table->string('fuso_horario')->default('America/Sao_Paulo');
            $table->enum('formato_data', ['dd/mm/aaaa', 'mm/dd/aaaa', 'aaaa-mm-dd'])->default('dd/mm/aaaa');
            $table->enum('formato_hora', ['12h', '24h'])->default('24h');
            $table->boolean('exibir_segundos')->default(false);

            // Preferências de interface
            $table->integer('itens_por_pagina')->default(15);
            $table->string('tema_visual')->default('light');

            // Idioma e moeda (fixos nesta versão, podem variar em futuro)
            $table->string('idioma')->default('pt_BR');
            $table->string('moeda')->default('BRL');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracoes_sistema');
    }
};
