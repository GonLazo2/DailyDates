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
        Schema::create('empresarios', function (Blueprint $table) {
            $table->id('id_Empresario');
            $table->string('nombre', 50);
            $table->string('apellidos', 50);
            $table->string('gmail', 50)->unique();
            $table->string('contrasenya', 10);
            $table->string('telefono', 9);
            $table->binary('foto_perfil')->nullable();
            $table->timestamps();
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresarios');
    }
};
