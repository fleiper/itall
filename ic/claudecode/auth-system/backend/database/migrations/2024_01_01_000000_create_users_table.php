<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                                   // id BIGINT AUTO_INCREMENT PK
            $table->string('nome');                         // nome VARCHAR(255)
            $table->string('email')->unique();              // email VARCHAR(255) UNIQUE
            $table->string('senha_hash');                  // senha_hash VARCHAR(255) bcrypt
            $table->rememberToken();                        // remember_token (opcional)
            $table->timestamps();                           // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
