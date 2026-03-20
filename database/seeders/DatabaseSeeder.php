<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Productos iniciales
        DB::table('productos')->insert([
            // Empanadas
            ['nombre' => 'Empanada de Pollo', 'tipo' => 'empanada', 'precio' => 2500, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Empanada Hawaiana', 'tipo' => 'empanada', 'precio' => 2800, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Empanada de Carne', 'tipo' => 'empanada', 'precio' => 2500, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Empanada de Queso', 'tipo' => 'empanada', 'precio' => 2200, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Empanada de Pipián', 'tipo' => 'empanada', 'precio' => 2300, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            // Papas Rellenas
            ['nombre' => 'Papa Rellena Mixta', 'tipo' => 'papa_rellena', 'precio' => 3500, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Papa Rellena de Pollo', 'tipo' => 'papa_rellena', 'precio' => 3500, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
            ['nombre' => 'Papa Rellena de Carne', 'tipo' => 'papa_rellena', 'precio' => 3500, 'activo' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Cliente de mostrador (reservado)
        DB::table('clientes')->insert([
            'tipo_documento' => 'CC',
            'numero_documento' => '0000000000',
            'nombre' => 'Cliente Mostrador',
            'direccion' => null,
            'ciudad' => null,
            'telefono' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
