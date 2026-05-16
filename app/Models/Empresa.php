<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Empresa extends Model
{
    protected $table = 'empresas';
    protected $primaryKey = 'id_Empresa';
    public $timestamps = false;

    protected $fillable = [
        'id_Empresario', 
        'nombre', 
        'CIF', 
        'Horario', 
        'ciudad', 
        'direccion', 
        'foto_empresa', 
        'fotos_empresa',
        'id_categoria',
        'dias_apertura',
        'max_citas_simultaneas',
        'desactivada',
        'vacaciones_desde',
        'vacaciones_hasta',
    ];

    protected $casts = [
        'dias_apertura' => 'array',
        'fotos_empresa' => 'array',
        'max_citas_simultaneas' => 'integer',
        'desactivada' => 'boolean',
        'vacaciones_desde' => 'date',
        'vacaciones_hasta' => 'date',
    ];

    public function propietario(){
        return $this->belongsTo(User::class, 'id_Empresario', 'id');
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_Categoria');
    }

    public function clientesFavoritos(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'favoritos',
            'id_Empresa',
            'id_Usuario',
            'id_Empresa',
            'id'
        )->withTimestamps();
    }

    public function getGaleriaFotosAttribute(): array
    {
        $fotos = collect($this->fotos_empresa ?? [])
            ->filter(fn ($foto) => is_string($foto) && trim($foto) !== '')
            ->values()
            ->all();

        if (!empty($fotos)) {
            return $fotos;
        }

        if (!empty($this->foto_empresa)) {
            return [(string) $this->foto_empresa];
        }

        return [];
    }
}
