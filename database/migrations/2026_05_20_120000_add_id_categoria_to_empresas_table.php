<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            if (!Schema::hasColumn('empresas', 'id_categoria')) {
                $table->unsignedBigInteger('id_categoria')->nullable()->after('direccion');
            }
        });

        if (Schema::hasColumn('empresas', 'id_categoria')) {
            $categoriaPorDefecto = DB::table('categorias')
                ->where('nombre', 'otros')
                ->value('id_Categoria') ?? DB::table('categorias')->value('id_Categoria');

            if ($categoriaPorDefecto !== null) {
                DB::table('empresas')
                    ->whereNull('id_categoria')
                    ->update(['id_categoria' => $categoriaPorDefecto]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('empresas', function (Blueprint $table) {
            if (Schema::hasColumn('empresas', 'id_categoria')) {
                $table->dropColumn('id_categoria');
            }
        });
    }
};
