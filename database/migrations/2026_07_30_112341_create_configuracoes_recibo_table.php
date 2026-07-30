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
        Schema::create('configuracoes_recibo', function (Blueprint $table) {
            $table->id();

            // Dados a exibir
            $table->string('nome_exibido')->nullable();
            $table->boolean('exibir_documento')->default(true);
            $table->boolean('exibir_telefone')->default(true);
            $table->boolean('exibir_endereco')->default(true);
            $table->boolean('exibir_logo')->default(true);

            // Textos
            $table->text('mensagem_agradecimento')->nullable();
            $table->text('texto_rodape')->nullable();
            $table->text('termos_observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('configuracoes_recibo');
    }
};
