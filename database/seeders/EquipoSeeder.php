<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class EquipoSeeder extends Seeder
{
    public function run(): void
    {
        $archivo = database_path('data/equipos.csv');

        $file = fopen($archivo, 'r');

        while (($columna = fgetcsv($file)) !== false) {

            DB::table('equipos')->insert([
                'numero_serie' => $columna[0],
                'marca' => $columna[1],
                'modelo' => $columna[2],
                'tipo' => $columna[3],
                'procesador' => $columna[4],
                'ram' => $columna[5],
                'almacenamiento' => $columna[6],
                'observaciones' => $columna[7],
                'fecha_compra' => $columna[8],
                'fecha_baja' => $columna[9],
                'proveedor' => $columna[10],
                'factura' => $columna[11],
            ]);
        }

        fclose($file);
    }
}
