<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'salud', 'descripcion' => 'Servicios de salud y bienestar.'],
            ['nombre' => 'restaurantes', 'descripcion' => 'Restaurantes, bares y cafeterias.'],
            ['nombre' => 'peluquerias', 'descripcion' => 'Peluquerias y cuidado personal.'],
            ['nombre' => 'extraescolares', 'descripcion' => 'Actividades extraescolares y formativas.'],
            ['nombre' => 'talleres', 'descripcion' => 'Talleres, formacion y cursos practicos.'],
            ['nombre' => 'comercio local', 'descripcion' => 'Comercios de proximidad y servicios locales.'],
            ['nombre' => 'otros', 'descripcion' => 'Otras categorias de negocio.'],
        ];

        DB::transaction(function () use ($categorias) {
            foreach ($categorias as $categoria) {
                $coincidencias = Categoria::query()
                    ->where('nombre', $categoria['nombre'])
                    ->orderBy('id_Categoria')
                    ->get();

                if ($coincidencias->isEmpty()) {
                    Categoria::query()->create($categoria);
                    continue;
                }

                $principal = $coincidencias->first();
                $principal->update(['descripcion' => $categoria['descripcion']]);

                $duplicadas = $coincidencias->slice(1);
                if ($duplicadas->isNotEmpty()) {
                    $idsDuplicadas = $duplicadas->pluck('id_Categoria')->all();

                    if (Schema::hasColumn('empresas', 'id_categoria')) {
                        DB::table('empresas')
                            ->whereIn('id_categoria', $idsDuplicadas)
                            ->update(['id_categoria' => $principal->id_Categoria]);
                    }

                    Categoria::query()
                        ->whereIn('id_Categoria', $idsDuplicadas)
                        ->delete();
                }
            }
        });
    }
}
