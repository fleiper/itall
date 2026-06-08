<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('descricao')->nullable();
            $table->string('prioridade')->nullable();
            $table->date('prazo')->nullable();
            $table->string('status')->default('pendente');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('tarefas_usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tarefa_id')->constrained('tarefas')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('subtarefas', function (Blueprint $table) {
            $table->id();
            $table->string('descricao');
            $table->string('status')->default('pendente');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('tarefa_id')->constrained('tarefas')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subtarefas');
        Schema::dropIfExists('tarefas_usuarios');
        Schema::dropIfExists('tarefas');
    }
};
