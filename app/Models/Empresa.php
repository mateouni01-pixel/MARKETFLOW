<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nombre'])]
class Empresa extends Model
{
    use HasFactory;

    // Forzamos el nombre de la tabla tal como la creaste en la base de datos
    protected $table = 'empresas';

    /**
     * Relación: Una empresa tiene muchos usuarios.
     */
    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class, 'empresa_id');
    }

    /**
     * Relación: Una empresa tiene muchos productos.
     */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class, 'empresa_id');
    }

    /**
     * Relación: Una empresa tiene muchos clientes.
     */
    public function clientes(): HasMany
    {
        return $this->hasMany(Cliente::class, 'empresa_id');
    }
}