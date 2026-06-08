<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela historicos.
     * Armazena cada expressão avaliada e seu resultado.
     */
    public function up(): void
    {
        Schema::create('historicos', function (Blueprint $table) {
            $table->id();                               // PK auto-increment
            $table->string('expressao')->notNull();     // expressão digitada
            $table->string('resultado')->notNull();     // número ou mensagem de erro
            $table->timestamp('criado_em')->useCurrent(); // equivalente ao created_at
            // Desativamos updated_at — histórico é imutável
        });
    }

    /**
     * Desfaz a migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos');
    }
};