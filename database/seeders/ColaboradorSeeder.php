<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColaboradorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $archivo = database_path('data/colaboradores.csv');

        $file = fopen($archivo, 'r');

        while (($columna = fgetcsv($file)) !== false) {

            DB::table('colaboradors')->insert([
                'nombre' => $columna[0],
                'puesto' => $columna[1],
                'telefono' => $columna[2],
                'tipo' => $columna[3],
                'usuario' => $columna[4],
                'usuario_contrasena' => $columna[5],
                'correo_electronico' => $columna[6],
                'correo_contrasena' => $columna[7],
                'usuarioEK' => $columna[8],
                'usuarioEK_contrasena' => $columna[9],
                'direccion' => $columna[10],
            ]);
        }

        fclose($file);
    }
}
