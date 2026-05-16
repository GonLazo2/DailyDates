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
        Schema::table('citas', function (Blueprint $table) {
            if (!Schema::hasColumn('citas', 'cliente_notificado_cancelacion')) {
                $table->boolean('cliente_notificado_cancelacion')
                    ->default(true)
                    ->after('motivo_cancelacion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            if (Schema::hasColumn('citas', 'cliente_notificado_cancelacion')) {
                $table->dropColumn('cliente_notificado_cancelacion');
            }
        });
    }
};
