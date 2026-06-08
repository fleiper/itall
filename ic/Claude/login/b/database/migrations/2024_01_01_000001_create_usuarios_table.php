<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela 'usuarios'.
     *
     * Campos:
     *  - id         → PK auto-increment
     *  - nome       → string, NOT NULL
     *  - email      → string, UNIQUE, NOT NULL
     *  - senha_hash → string (bcrypt), NOT NULL
     *  - criado_em  → alias de created_at (timestamp automático)
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome')->notNull();
            $table->string('email')->unique()->notNull();
            $table->string('senha_hash')->notNull();
            // Usa timestamps() para criado_em (created_at) e updated_at.
            // updated_at é mantido para rastreabilidade interna, mas não exposto.
            $table->timestamps();
        });
    }

    /**
     * Desfaz a criação da tabela.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};