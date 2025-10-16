<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use DB;

class ToDoListTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('to_do_lists')->insert([
            [
                'title' => 'Comprar pan:',
                'description' => 'Ir a la panadería antes de las 10',
                'completed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Estudiar Laravel:',
                'description' => 'Repasar migraciones y seeders',
                'completed' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Hacer ejercicio:',
                'description' => 'Correr 30 minutos',
                'completed' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}