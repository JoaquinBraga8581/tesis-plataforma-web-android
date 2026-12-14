<?php

namespace Database\Seeders;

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
        // User::factory(10)->create();
                                $this->call(OutfitSeeder::class);
                        $this->call(CategoriaSeeder::class);
                        $this->call(ModalidadSeeder::class);

                $this->call(NoticiaSeeder::class);
        $this->call(NacionalidadSeeder::class);
        $this->call(RolSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(ProductoSeeder::class);
        $this->call(CursoSeeder::class);
        $this->call(EstadoSeeder::class);
        $this->call(TipoSeeder::class);
        $this->call(ClaseSeeder::class);
        $this->call(CompraSeeder::class);
        $this->call(CursoAlumnoSeeder::class);

    }
}
