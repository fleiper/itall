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
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('status')->default('pendente');
            $table->string('descricao')->nullable();
            $table->string('prioridade')->nullable();
            $table->date('prazo')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        //banco de dados para guardar os tokens invalidos
        Schema::create('blacklists', function (Blueprint $table) {
            $table->id();
            $table->string('token_hash')->unique();
            $table->timestamp('revogado_em');
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('tarefas');
        Schema::dropIfExists('blacklist');
    }
};
