<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'tipo_documento',
        'numero_documento',
        'nombre',
        'direccion',
        'ciudad',
        'telefono',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function tieneVentas(): bool
    {
        return $this->ventas()->exists();
    }

    // El número de documento especial del cliente mostrador
    const MOSTRADOR_DOCUMENTO = '0000000000';

    public function esMostrador(): bool
    {
        return $this->numero_documento === self::MOSTRADOR_DOCUMENTO;
    }
}
