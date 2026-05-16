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
        Schema::table('empresas', function (Blueprint $table) {
            if (!Schema::hasColumn('empresas', 'dias_apertura')) {
                $table->json('dias_apertura')->nullable()->after('Horario');
            }

            if (!Schema::hasColumn('empresas', 'max_citas_simultaneas')) {
                $table->unsignedInteger('max_citas_simultaneas')->default(1)->after('dias_apertura');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            if (Schema::hasColumn('empresas', 'max_citas_simultaneas')) {
                $table->dropColumn('max_citas_simultaneas');
            }

            if (Schema::hasColumn('empresas', 'dias_apertura')) {
                $table->dropColumn('dias_apertura');
            }
        });
    }
};
