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
        Schema::create('projetos', function (Blueprint $table) {
            $table->id();

            $table->string('nome');

            $table->text('descricao')->nullable();

            $table->foreignId('usuario_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
        Schema::create('tarefas', function (Blueprint $table) {

            $table->id();

            $table->string('titulo');

            $table->string('status');

            $table->foreignId('projeto_id')
                ->constrained('projetos')
                ->onDelete('cascade');

            $table->timestamps();

            Schema::create('subtarefas', function (Blueprint $table) {

                $table->id();

                $table->string('titulo');

                $table->boolean('concluida')
                    ->default(false);

                $table->foreignId('tarefa_id')
                    ->constrained('tarefas')
                    ->onDelete('cascade');

                $table->timestamps();
            });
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

    }
};
