<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParcelaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // FINCA 1 (Almeria, 40 hectáreas) - Tomates
        DB::table('parcelas')->insert(['nombre' => 'Parcela1', 'finca_id' => 1,
            'tipo_cultivos_id' => 4, 'hectareas' => 12, 'fecha_siembra' => '2025-03-15',
            'estado' => 'en_cultivo', 'notas' => 'Tomates cherry en plena producción']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela2', 'finca_id' => 1,
            'tipo_cultivos_id' => 4, 'hectareas' => 15, 'fecha_siembra' => '2025-04-10',
            'estado' => 'en_cultivo', 'notas' => 'Segunda plantación de tomates']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela3', 'finca_id' => 1,
            'tipo_cultivos_id' => 5, 'hectareas' => 8, 'fecha_siembra' => '2025-05-20',
            'estado' => 'preparacion', 'notas' => 'Preparando para rotación con lechuga']);

// FINCA 2 (Granada, 45 hectáreas) - Polifacética
        DB::table('parcelas')->insert(['nombre' => 'Parcela4', 'finca_id' => 2,
            'tipo_cultivos_id' => 1, 'hectareas' => 18, 'fecha_siembra' => '2024-11-01',
            'estado' => 'en_cultivo', 'notas' => 'Olivos centenarios en producción']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela5', 'finca_id' => 2,
            'tipo_cultivos_id' => 7, 'hectareas' => 12, 'fecha_siembra' => '2023-02-14',
            'estado' => 'en_cultivo', 'notas' => 'Almendros de variedad Marcona']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela6', 'finca_id' => 2,
            'tipo_cultivos_id' => 9, 'hectareas' => 10, 'fecha_siembra' => '2025-10-05',
            'estado' => 'en_descanso', 'notas' => 'Barbecho después de cosecha de trigo']);

// FINCA 3 (Málaga, 50 hectáreas) - Tropical agrotech
        DB::table('parcelas')->insert(['nombre' => 'Parcela7', 'finca_id' => 3,
            'tipo_cultivos_id' => 8, 'hectareas' => 20, 'fecha_siembra' => '2024-03-20',
            'estado' => 'en_cultivo', 'notas' => 'Aguacates con riego tecnificado']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela8', 'finca_id' => 3,
            'tipo_cultivos_id' => 8, 'hectareas' => 18, 'fecha_siembra' => '2024-04-15',
            'estado' => 'en_cultivo', 'notas' => 'Segunda sección de aguacates']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela9', 'finca_id' => 3,
            'tipo_cultivos_id' => 6, 'hectareas' => 8, 'fecha_siembra' => '2023-01-10',
            'estado' => 'preparacion', 'notas' => 'Viñedo experimental en preparación']);

// FINCA 4 (Murcia, 28 hectáreas) - Cítricos
        DB::table('parcelas')->insert(['nombre' => 'Parcela10', 'finca_id' => 4,
            'tipo_cultivos_id' => 2, 'hectareas' => 15, 'fecha_siembra' => '2023-11-20',
            'estado' => 'en_cultivo', 'notas' => 'Naranjos Valencia Late']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela11', 'finca_id' => 4,
            'tipo_cultivos_id' => 3, 'hectareas' => 10, 'fecha_siembra' => '2023-12-05',
            'estado' => 'en_cultivo', 'notas' => 'Limoneros variedad Fino']);

// FINCA 5 (Jaén, 12 hectáreas) - Cooperativa
        DB::table('parcelas')->insert(['nombre' => 'Parcela12', 'finca_id' => 5,
            'tipo_cultivos_id' => 1, 'hectareas' => 10, 'fecha_siembra' => '2022-10-15',
            'estado' => 'en_cultivo', 'notas' => 'Olivar cooperativo tradicional']);

// FINCA 6 (Almería, 60 hectáreas) - Tomates pera
        DB::table('parcelas')->insert(['nombre' => 'Parcela13', 'finca_id' => 6,
            'tipo_cultivos_id' => 4, 'hectareas' => 20, 'fecha_siembra' => '2025-02-28',
            'estado' => 'en_cultivo', 'notas' => 'Tomates pera en invernadero']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela14', 'finca_id' => 6,
            'tipo_cultivos_id' => 4, 'hectareas' => 18, 'fecha_siembra' => '2025-03-10',
            'estado' => 'en_cultivo', 'notas' => 'Segunda línea de tomates pera']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela15', 'finca_id' => 6,
            'tipo_cultivos_id' => 5, 'hectareas' => 12, 'fecha_siembra' => '2025-04-05',
            'estado' => 'preparacion', 'notas' => 'Lechuga iceberg en preparación']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela16', 'finca_id' => 6,
            'tipo_cultivos_id' => 4, 'hectareas' => 8, 'fecha_siembra' => '2025-05-12',
            'estado' => 'en_descanso', 'notas' => 'Rotación de cultivo']);

// FINCA 7 (Murcia, 82 hectáreas) - Cítricos Carlos Alcaraz
        DB::table('parcelas')->insert(['nombre' => 'Parcela17', 'finca_id' => 7,
            'tipo_cultivos_id' => 2, 'hectareas' => 25, 'fecha_siembra' => '2022-11-01',
            'estado' => 'en_cultivo', 'notas' => 'Naranjos Navel en plena producción']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela18', 'finca_id' => 7,
            'tipo_cultivos_id' => 3, 'hectareas' => 22, 'fecha_siembra' => '2022-12-15',
            'estado' => 'en_cultivo', 'notas' => 'Limoneros Verna de alta calidad']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela19', 'finca_id' => 7,
            'tipo_cultivos_id' => 2, 'hectareas' => 20, 'fecha_siembra' => '2023-01-20',
            'estado' => 'en_cultivo', 'notas' => 'Mandarinos Clemenules']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela20', 'finca_id' => 7,
            'tipo_cultivos_id' => 3, 'hectareas' => 12, 'fecha_siembra' => '2023-02-10',
            'estado' => 'preparacion', 'notas' => 'Expansión de limoneros']);

// FINCA 8 (Granada, 35 hectáreas) - Loja en pendiente
        DB::table('parcelas')->insert(['nombre' => 'Parcela21', 'finca_id' => 8,
            'tipo_cultivos_id' => 1, 'hectareas' => 15, 'fecha_siembra' => '2021-03-15',
            'estado' => 'en_cultivo', 'notas' => 'Olivar en terrazas adaptado al terreno']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela22', 'finca_id' => 8,
            'tipo_cultivos_id' => 7, 'hectareas' => 12, 'fecha_siembra' => '2022-10-20',
            'estado' => 'en_cultivo', 'notas' => 'Almendros en ladera controlada']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela23', 'finca_id' => 8,
            'tipo_cultivos_id' => 6, 'hectareas' => 6, 'fecha_siembra' => '2023-03-05',
            'estado' => 'en_descanso', 'notas' => 'Viñedo en reposo vegetativo']);

// FINCA 9 (Málaga, 40 hectáreas) - Subtropical determinada
        DB::table('parcelas')->insert(['nombre' => 'Parcela24', 'finca_id' => 9,
            'tipo_cultivos_id' => 8, 'hectareas' => 16, 'fecha_siembra' => '2024-02-10',
            'estado' => 'en_cultivo', 'notas' => 'Aguacates Hass de primera calidad']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela25', 'finca_id' => 9,
            'tipo_cultivos_id' => 8, 'hectareas' => 14, 'fecha_siembra' => '2024-03-18',
            'estado' => 'en_cultivo', 'notas' => 'Aguacates Bacon para exportación']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela26', 'finca_id' => 9,
            'tipo_cultivos_id' => 4, 'hectareas' => 8, 'fecha_siembra' => '2025-04-22',
            'estado' => 'preparacion', 'notas' => 'Tomates cherry subtropical']);

// FINCA 10 (Almería, 33 hectáreas) - Modalidades europeas
        DB::table('parcelas')->insert(['nombre' => 'Parcela27', 'finca_id' => 10,
            'tipo_cultivos_id' => 4, 'hectareas' => 14, 'fecha_siembra' => '2025-03-08',
            'estado' => 'en_cultivo', 'notas' => 'Tomates rama certificados']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela28', 'finca_id' => 10,
            'tipo_cultivos_id' => 5, 'hectareas' => 10, 'fecha_siembra' => '2025-04-15',
            'estado' => 'en_cultivo', 'notas' => 'Lechugas variadas ecológicas']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela29', 'finca_id' => 10,
            'tipo_cultivos_id' => 4, 'hectareas' => 7, 'fecha_siembra' => '2025-05-01',
            'estado' => 'en_descanso', 'notas' => 'Parcela entre ciclos']);

// FINCA 11 (Murcia, 44 hectáreas) - Principal cooperativa
        DB::table('parcelas')->insert(['nombre' => 'Parcela30', 'finca_id' => 11,
            'tipo_cultivos_id' => 2, 'hectareas' => 18, 'fecha_siembra' => '2023-10-12',
            'estado' => 'en_cultivo', 'notas' => 'Naranjos cooperativa central']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela31', 'finca_id' => 11,
            'tipo_cultivos_id' => 3, 'hectareas' => 15, 'fecha_siembra' => '2023-11-20',
            'estado' => 'en_cultivo', 'notas' => 'Limoneros asociados']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela32', 'finca_id' => 11,
            'tipo_cultivos_id' => 10, 'hectareas' => 9, 'fecha_siembra' => '2025-09-15',
            'estado' => 'preparacion', 'notas' => 'Maíz forrajero cooperativo']);

// FINCA 12 (Sevilla, 56 hectáreas) - Sevillana curro
        DB::table('parcelas')->insert(['nombre' => 'Parcela33', 'finca_id' => 12,
            'tipo_cultivos_id' => 1, 'hectareas' => 20, 'fecha_siembra' => '2020-11-05',
            'estado' => 'en_cultivo', 'notas' => 'Olivar tradicional sevillano']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela34', 'finca_id' => 12,
            'tipo_cultivos_id' => 9, 'hectareas' => 16, 'fecha_siembra' => '2025-10-20',
            'estado' => 'en_cultivo', 'notas' => 'Trigo duro de calidad']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela35', 'finca_id' => 12,
            'tipo_cultivos_id' => 10, 'hectareas' => 12, 'fecha_siembra' => '2025-09-10',
            'estado' => 'en_descanso', 'notas' => 'Maíz tras rotación']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela36', 'finca_id' => 12,
            'tipo_cultivos_id' => 6, 'hectareas' => 6, 'fecha_siembra' => '2024-01-15',
            'estado' => 'preparacion', 'notas' => 'Viñedo experimental sevillano']);

// Parcelas adicionales distribuidas
        DB::table('parcelas')->insert(['nombre' => 'Parcela37', 'finca_id' => 3,
            'tipo_cultivos_id' => 4, 'hectareas' => 4, 'fecha_siembra' => '2025-05-15',
            'estado' => 'en_cultivo', 'notas' => 'Tomates complementarios']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela38', 'finca_id' => 5,
            'tipo_cultivos_id' => 7, 'hectareas' => 2, 'fecha_siembra' => '2024-02-28',
            'estado' => 'en_cultivo', 'notas' => 'Almendros jóvenes cooperativa']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela39', 'finca_id' => 8,
            'tipo_cultivos_id' => 9, 'hectareas' => 2, 'fecha_siembra' => '2025-11-01',
            'estado' => 'preparacion', 'notas' => 'Trigo en terraza superior']);

        DB::table('parcelas')->insert(['nombre' => 'Parcela40', 'finca_id' => 11,
            'tipo_cultivos_id' => 5, 'hectareas' => 2, 'fecha_siembra' => '2025-06-10',
            'estado' => 'en_cultivo', 'notas' => 'Lechuga rotación cooperativa']);


    }
}
