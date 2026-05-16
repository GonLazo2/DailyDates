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
            if (!Schema::hasColumn('empresas', 'desactivada')) {
                $table->boolean('desactivada')->default(false)->after('id_categoria');
            }

            if (!Schema::hasColumn('empresas', 'vacaciones_desde')) {
                $table->date('vacaciones_desde')->nullable()->after('desactivada');
            }

            if (!Schema::hasColumn('empresas', 'vacaciones_hasta')) {
                $table->date('vacaciones_hasta')->nullable()->after('vacaciones_desde');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            if (Schema::hasColumn('empresas', 'vacaciones_hasta')) {
                $table->dropColumn('vacaciones_hasta');
            }

            if (Schema::hasColumn('empresas', 'vacaciones_desde')) {
                $table->dropColumn('vacaciones_desde');
            }

            if (Schema::hasColumn('empresas', 'desactivada')) {
                $table->dropColumn('desactivada');
            }
        });
    }
};
