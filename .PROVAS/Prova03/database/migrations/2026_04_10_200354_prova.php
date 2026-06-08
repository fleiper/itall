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
        Schema::create('colaboradores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('descricao')->unique();
        });
        Schema::create('ordem', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('descricao');
            $table->string('status');
            $table->foreignId('colaborador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('colaboradores');
        Schema::dropIfExists('ordem');
    }
};
