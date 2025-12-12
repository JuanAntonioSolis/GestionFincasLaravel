<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Estadísticas básicas
        $total_fincas = $user->fincas->count();
        $hectareas_totales = $user->fincas->sum('hectareas_totales');
        $total_parcelas = $user->fincas->sum(function($finca) {
            return $finca->parcelas->count();
        });

        // Distribución de cultivos
        $distribucion_cultivos = [];
        foreach($user->fincas as $finca) {
            foreach($finca->parcelas as $parcela) {
                if($parcela->tipo_cultivo) {
                    $nombre_cultivo = $parcela->tipo_cultivo->nombre;
                    if(!isset($distribucion_cultivos[$nombre_cultivo])) {
                        $distribucion_cultivos[$nombre_cultivo] = 0;
                    }
                    $distribucion_cultivos[$nombre_cultivo]++;
                }
            }
        }

        // Distribución por estado
        $distribucion_estados = [];
        foreach($user->fincas as $finca) {
            foreach($finca->parcelas as $parcela) {
                $estado = $parcela->estado;
                if(!isset($distribucion_estados[$estado])) {
                    $distribucion_estados[$estado] = 0;
                }
                $distribucion_estados[$estado]++;
            }
        }

        return view('home', compact(
            'user',
            'total_fincas',
            'hectareas_totales',
            'total_parcelas',
            'distribucion_cultivos',
            'distribucion_estados'
        ));
    }
}
