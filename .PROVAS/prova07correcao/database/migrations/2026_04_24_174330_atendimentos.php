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
        Schema::create('atendimentos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('status')->default('pendente');
            $table->string('descricao')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('blacklists', function (Blueprint $table) {
            $table->id();
            $table->string('token_hash')->unique();
            $table->timestamp('expirado_em');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atendimentos');
        Schema::dropIfExists('blacklist');
    }
};
