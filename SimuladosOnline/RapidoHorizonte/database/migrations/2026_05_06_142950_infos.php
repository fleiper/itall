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
        Schema::create('viagems', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('destino');
            $table->date('prazo');
            $table->string('prioridade');
            $table->string('status');
            $table->string("frota");
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('entregas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('viagem_id')->constrained('viagems')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('status');
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('viagems');
        Schema::dropIfExists('entregas');
    }
};
