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
        Schema::create('favoritos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_Usuario');
            $table->unsignedBigInteger('id_Empresa');
            $table->timestamps();

            $table->primary(['id_Usuario', 'id_Empresa']);

            $table->foreign('id_Usuario')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->foreign('id_Empresa')
                ->references('id_Empresa')
                ->on('empresas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('favoritos');
    }
};
