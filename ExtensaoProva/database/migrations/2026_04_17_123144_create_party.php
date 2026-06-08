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
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
        Schema::create('participantes', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
        Schema::create('inscritos', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
        Schema::create('atividades', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('eventos');
        Schema::dropIfExists('participantes');
        Schema::dropIfExists('inscritos');
        Schema::dropIfExists('atividades');
    }
};
