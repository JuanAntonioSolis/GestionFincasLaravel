<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\table;

class FincaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Insertar Fincas.../////////////////////
        DB::table('fincas')->insert(['nombre' => 'Finca1','ubicacion' => 'Almeria',
        'hectareas_totales' => 40,'descripcion' => 'Finca de tomates cherry','user_id' => 1]);

        DB::table('fincas')->insert(['nombre' => 'Finca2','ubicacion' => 'Granada',
            'hectareas_totales' => 45,'descripcion' => 'Finca polifacética granadina','user_id' => 2]);

        DB::table('fincas')->insert(['nombre' => 'Finca3','ubicacion' => 'Malaga',
            'hectareas_totales' => 50,'descripcion' => 'Finca tropical agrotech','user_id' => 5]);

        DB::table('fincas')->insert(['nombre' => 'Finca4','ubicacion' => 'Murcia',
            'hectareas_totales' => 28,'descripcion' => 'Finca cítrica acho','user_id' => 4]);

        DB::table('fincas')->insert(['nombre' => 'Finca5','ubicacion' => 'Jaen',
            'hectareas_totales' => 12,'descripcion' => 'Finca cooperativa jienense','user_id' => 6]);

        DB::table('fincas')->insert(['nombre' => 'Finca6','ubicacion' => 'Almeria',
            'hectareas_totales' => 60,'descripcion' => 'Finca de tomates pera','user_id' => 1]);

        DB::table('fincas')->insert(['nombre' => 'Finca7','ubicacion' => 'Murcia',
            'hectareas_totales' => 82,'descripcion' => 'Finca de cítricos Carlos Alcaraz','user_id' => 4]);

        DB::table('fincas')->insert(['nombre' => 'Finca8','ubicacion' => 'Granada',
            'hectareas_totales' => 35,'descripcion' => 'Finca Loja en pendiente','user_id' => 2]);

        DB::table('fincas')->insert(['nombre' => 'Finca9','ubicacion' => 'Malaga',
            'hectareas_totales' => 40,'descripcion' => 'Finca subtropical determinada','user_id' => 5]);

        DB::table('fincas')->insert(['nombre' => 'Finca10','ubicacion' => 'Almeria',
            'hectareas_totales' => 33,'descripcion' => 'Finca de modalidades europeas','user_id' => 1]);

        DB::table('fincas')->insert(['nombre' => 'Finca11','ubicacion' => 'Murcia',
            'hectareas_totales' => 44,'descripcion' => 'Finca principal cooperativa murciana','user_id' => 4]);

        DB::table('fincas')->insert(['nombre' => 'Finca12','ubicacion' => 'Sevilla',
            'hectareas_totales' => 56,'descripcion' => 'Finca sevillana curro','user_id' => 6]);

    }
}
