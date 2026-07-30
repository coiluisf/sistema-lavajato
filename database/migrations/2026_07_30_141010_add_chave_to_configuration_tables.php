<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('configuracoes_recibo', function (Blueprint $table) {
            if (! Schema::hasColumn('configuracoes_recibo', 'chave')) {
                $table->string('chave')->default('principal')->unique()->after('id');
            }
        });

        Schema::table('configuracoes_sistema', function (Blueprint $table) {
            if (! Schema::hasColumn('configuracoes_sistema', 'chave')) {
                $table->string('chave')->default('principal')->unique()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('configuracoes_recibo', function (Blueprint $table) {
            if (Schema::hasColumn('configuracoes_recibo', 'chave')) {
                $table->dropColumn('chave');
            }
        });

        Schema::table('configuracoes_sistema', function (Blueprint $table) {
            if (Schema::hasColumn('configuracoes_sistema', 'chave')) {
                $table->dropColumn('chave');
            }
        });
    }
};
