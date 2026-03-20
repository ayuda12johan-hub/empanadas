<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $fillable = [
        'nombre',
        'tipo',
        'precio',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'precio' => 'decimal:2',
    ];

    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class);
    }

    public function tieneVentas(): bool
    {
        return $this->detalleVentas()->exists();
    }

    public function getTipoLabelAttribute(): string
    {
        return match($this->tipo) {
            'empanada' => 'Empanada',
            'papa_rellena' => 'Papa Rellena',
            default => ucfirst($this->tipo),
        };
    }
}
