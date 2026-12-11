<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'direccion',
        'estado'
    ];

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}
