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
            if (!Schema::hasColumn('citas', 'estado')) {
                $table->string('estado', 20)->default('confirmada')->after('pedido');
            }

            if (!Schema::hasColumn('citas', 'motivo_cancelacion')) {
                $table->text('motivo_cancelacion')->nullable()->after('estado');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('citas', function (Blueprint $table) {
            if (Schema::hasColumn('citas', 'motivo_cancelacion')) {
                $table->dropColumn('motivo_cancelacion');
            }

            if (Schema::hasColumn('citas', 'estado')) {
                $table->dropColumn('estado');
            }
        });
    }
};
