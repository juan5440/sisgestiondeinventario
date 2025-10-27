<?php

namespace Database\Seeders;

use App\Models\categoria;
use App\Models\Sucursal;
use App\Models\producto;
use App\Models\Proveedor;   
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Sucursal::factory(10)->create();
        categoria::factory(50)->create();
        producto::factory(200)->create();
        Proveedor::factory(50)->create();

        user::factory(10)->create([
            'name' => 'Juan Gabriel Soto',
            'email' => 'admin123@gmail.com',
            'password' => bcrypt('admin123') // Default password for all users
        ]);
    }
}
