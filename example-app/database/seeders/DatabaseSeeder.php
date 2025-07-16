<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Curso;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();
        $curso = new Curso();
        $curso->name = 'Pruebas y Calidad de Software';
        $curso->description = 'Asignatura de Ingeniería de Sistemas e Informática';
        $curso->category = 'Desarrollo Web';
        
        $curso->save();

        $curso2 = new Curso();
        $curso2->name = 'Analisis de Diseño de Sistemas';
        $curso2->description = 'Asignatura de Ingeniería de Sistemas e Informática';
        $curso2->category = 'Desarrollo Web';
        $curso2->save();

        $curso3 = new Curso();
        $curso3->name = 'Diseño de interfaces de Software';
        $curso3->description = 'Asignatura de Ingeniería de Sistemas e Informática';
        $curso3->category = 'Desarrollo Web';
        $curso3->save();
    }
}
