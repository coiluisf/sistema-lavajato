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
        Schema::create('estabelecimentos', function (Blueprint $table) {
            $table->id();

            // Chave única: garante apenas um estabelecimento principal
            $table->string('chave')->unique()->default('principal');

            // Dados gerais
            $table->string('nome_fantasia');
            $table->string('razao_social')->nullable();
            $table->enum('tipo_documento', ['cpf', 'cnpj'])->nullable();
            $table->string('documento')->nullable()->unique();
            $table->string('inscricao_estadual')->nullable();
            $table->string('inscricao_municipal')->nullable();
            $table->string('responsavel')->nullable();
            $table->date('inicio_atividades')->nullable();
            $table->text('descricao')->nullable();

            // Endereço
            $table->string('cep')->nullable();
            $table->string('logradouro')->nullable();
            $table->string('numero')->nullable();
            $table->string('complemento')->nullable();
            $table->string('bairro')->nullable();
            $table->string('cidade')->nullable();
            $table->char('estado', 2)->nullable();
            $table->text('referencia')->nullable();

            // Contatos
            $table->string('telefone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('site')->nullable();
            $table->string('instagram')->nullable();
            $table->string('facebook')->nullable();
            $table->text('texto_atendimento')->nullable();

            // Aparência
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->char('cor_primaria', 7)->nullable();
            $table->char('cor_secundaria', 7)->nullable();
            $table->char('cor_destaque', 7)->nullable();
            $table->boolean('exibir_nome_com_logo')->default(true);

            $table->boolean('ativo')->default(true);
            $table->timestamps();

            // Índices
            $table->index('chave');
            $table->index('ativo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estabelecimentos');
    }
};
