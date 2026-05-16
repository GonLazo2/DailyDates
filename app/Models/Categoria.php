<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $primaryKey = 'id_Categoria';
    protected $fillable = ['nombre', 'descripcion'];

    public function empresas()
    {
        return $this->hasMany(Empresa::class, 'id_categoria', 'id_Categoria');
    }
}