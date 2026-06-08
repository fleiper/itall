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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('senha_hash');
            $table->timestamp('criado_em')->useCurrent();
        });
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('descricao')->nullable();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
        });
        Schema::create('tarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->enum('status', ['PENDENTE', 'EM_ANDAMENTO', 'CONCLUIDA']);
            $table->foreignId('projeto_id')->constrained('projetos')->onDelete('cascade');
        });
        Schema::create('subtarefas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->boolean('concluida')->default(false);
            $table->foreignId('tarefa_id')->constrained('tarefas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subtarefas');
                Schema::dropIfExists('tarefas');


                        Schema::dropIfExists('projetos');


                                Schema::dropIfExists('usuarios');

    }
};
