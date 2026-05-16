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
        Schema::create('citas', function (Blueprint $table) {
            $table->date('fecha');
            $table->time('hora');
            $table->unsignedBigInteger('id_Empresa');
            $table->unsignedBigInteger('id_Usuario');
            $table->string('pedido', 255)->nullable();
            $table->timestamps();

            $table->primary(['fecha', 'hora', 'id_Empresa']);

            $table->foreign('id_Empresa')
                ->references('id_Empresa')
                ->on('empresas')
                ->onDelete('cascade');

            $table->foreign('id_Usuario')
                ->references('id_Usuario')
                ->on('usuarios')
                ->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
