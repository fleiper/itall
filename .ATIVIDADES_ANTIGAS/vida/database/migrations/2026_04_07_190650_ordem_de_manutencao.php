<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        //inserção das colunas na tabela ordem
            Schema::create('OrdemDeManutencao', function (Blueprint $table) {
            $table->id(); //id bigInt
            $table->string('equipamento'); //string
            $table->string('descricao'); //string
            $table->string('status'); //string / enum
            $table->timestamps();
        });


    }

   
    public function down(): void
    {
        Schema::dropIfExists('OrdemDeManutencao');
    }
};
