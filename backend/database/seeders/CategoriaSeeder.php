<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Bebidas', 'descripcion' => 'Bebidas gaseosas, jugos, aguas'],
            ['nombre' => 'Abarrotes', 'descripcion' => 'Productos de despensa básica'],
            ['nombre' => 'Lácteos', 'descripcion' => 'Leche, yogurt, quesos'],
            ['nombre' => 'Snacks', 'descripcion' => 'Papas fritas, galletas, dulces'],
            ['nombre' => 'Limpieza', 'descripcion' => 'Productos de aseo y limpieza'],
            ['nombre' => 'Panadería', 'descripcion' => 'Pan, pasteles, productos de panadería'],
            ['nombre' => 'Congelados', 'descripcion' => 'Productos congelados'],
            ['nombre' => 'Otros', 'descripcion' => 'Productos varios'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}