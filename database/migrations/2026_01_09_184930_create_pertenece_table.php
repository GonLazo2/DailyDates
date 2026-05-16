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
        Schema::create('pertenece', function (Blueprint $table) {
            $table->unsignedBigInteger('id_Categoria');
            $table->unsignedBigInteger('id_Empresa');

            $table->foreign('id_Categoria')
                ->references('id_Categoria')
                ->on('categorias')
                ->onDelete('cascade');

            $table->foreign('id_Empresa')
                ->references('id_Empresa')
                ->on('empresas')
                ->onDelete('cascade');

            $table->primary(['id_Categoria', 'id_Empresa']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pertenece');
    }
};
