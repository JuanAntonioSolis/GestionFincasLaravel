<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TipoCultivoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tipo_cultivos')->insert(['nombre' => 'Olivo', 'nombre_cientifico' => 'Olea europaea',
            'familia' => 'Oleaceae', 'ciclo' => 'anual',
            'descripcion' => 'Árbol perennifolio que puede alcanzar hasta 15 metros de altura, con tronco grueso, retorcido y corteza grisácea o plateada.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Naranjo', 'nombre_cientifico' => 'Citrus sinensis',
            'familia' => 'Rutáceas', 'ciclo' => 'perenne',
            'descripcion' => 'Árbol frutal perenne de la familia Rutáceas, de porte mediano que alcanza entre tres y cinco metros de altura.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Limonero', 'nombre_cientifico' => 'Citrus limon',
            'familia' => 'Rutáceas', 'ciclo' => 'perenne',
            'descripcion' => 'Pequeño árbol perenne de 3 a 6 metros de altura, con copa amplia y ramas provistas de espinas duras y gruesas.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Tomate', 'nombre_cientifico' => 'Solanum lycopersicum',
            'familia' => 'Solanaceae', 'ciclo' => 'anual',
            'descripcion' => 'Planta herbácea anual o perenne de la familia Solanaceae, cultivada ampliamente por su fruto comestible.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Lechuga', 'nombre_cientifico' => 'Lactuca sativa',
            'familia' => 'Asteraceae', 'ciclo' => 'anual',
            'descripcion' => 'Presenta un sistema radicular pivotante y corto, que no sobrepasa los 25 cm de profundidad, y se desarrolla en roseta, con hojas dispuestas alrededor de un tallo central corto y cilíndrico que se alarga durante la floración.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Vid', 'nombre_cientifico' => 'Vitis vinifera',
            'familia' => 'Vitáceas', 'ciclo' => 'perenne',
            'descripcion' => 'Planta trepadora y semileñosa perteneciente a la familia de las vitáceas, con tronco retorcido y corteza gruesa, que puede alcanzar más de 30 metros de altura.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Almendro', 'nombre_cientifico' => 'Prunus dulcis',
            'familia' => 'Rosaceae', 'ciclo' => 'perenne',
            'descripcion' => 'Árbol caducifolio de la familia de las rosáceas, que puede alcanzar entre 3 y 10 metros de altura, con un tronco tortuoso y corteza agrietada y grisácea en los ejemplares adultos.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Aguacate', 'nombre_cientifico' => 'Persea americana',
            'familia' => 'Lauraceae', 'ciclo' => 'bianual',
            'descripcion' => 'Árbol tropical de la familia Lauraceae que puede alcanzar hasta 20 metros de altura, aunque en cultivo se suele mantener más bajo.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Trigo', 'nombre_cientifico' => 'Triticum',
            'familia' => 'Poaceae', 'ciclo' => 'anual',
            'descripcion' => 'El trigo es una planta anual de la familia de las gramíneas (Poaceae), ampliamente cultivada en todo el mundo.']);

        DB::table('tipo_cultivos')->insert(['nombre' => 'Maíz', 'nombre_cientifico' => 'Zea mays',
            'familia' => 'Poaceae', 'ciclo' => 'anual',
            'descripcion' => 'El maíz (Zea mays) es una planta anual de la familia de las gramíneas, con tallo grueso y erecto que puede alcanzar entre 1,5 y 3 metros de altura, aunque algunas variedades pueden llegar hasta 4 metros.']);

    }
}
