<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 100);
            $table->string('endereco', 255);
            $table->string('telefone', 20);
            $table->string('email', 100);

            $table->string('nome_dono', 100);
            $table->string('telefone_dono', 20);
            $table->string('email_dono', 100);

            $table->string('nome_contato', 100);
            $table->string('telefone_contato', 20);
            $table->string('email_contato', 100);

            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('empresa_id')->constrained();
            $table->string('nome_en', 100);
            $table->string('nome_fr', 100);
            $table->string('gtin', 14)->unique()->index();
            $table->text('descricao_en');
            $table->text('descricao_fr');
            $table->string('marca', 50);
            $table->string('origem', 50);
            $table->decimal('peso_embalado', 8, 2);
            $table->decimal('peso_liquido', 8, 2);
            $table->string('conteudo_liquido', 50);
            $table->string('unidade_medida', 10);

            $table->boolean('oculto')->default(false);
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('produtos');
        Schema::dropIfExists('empresas');
    }
};
