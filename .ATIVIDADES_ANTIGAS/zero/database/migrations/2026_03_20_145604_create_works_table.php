<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->text('descricao');
            $table->foreignId('manager_id')->constrained('users');
            $table->timestamps();
        });
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('status', ['pendente', 'andamento', 'concluida']);
            $table->date('prazo');
            $table->enum('prioridade', ['baixa', 'media', 'alta']);
            $table->foreignId('projeto_id')->constrained()->cascadeOnDelete();
            $table->foreignId('func_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('subtarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descricao');
            $table->enum('status', ['pendente', 'andamento', 'concluida']);
            $table->date('prazo');
            $table->enum('prioridade', ['baixa', 'media', 'alta']);
            $table->foreignId('tarefa_id')->constrained()->cascadeOnDelete();
            $table->foreignId('responsavel_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('subtarefas');
        Schema::dropIfExists('tarefas');
        Schema::dropIfExists('projetos');
    }
};
