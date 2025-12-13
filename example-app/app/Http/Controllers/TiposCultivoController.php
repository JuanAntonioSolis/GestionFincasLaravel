<?php

namespace App\Http\Controllers;

use App\Http\Resources\TiposCultivoResource;
use App\Models\TipoCultivo;
use Illuminate\Http\Request;

class TiposCultivoController extends Controller
{
    public function index(Request $request)
    {
        $ciclo_filtro = $request->get('ciclo');

        $tipos_cultivo = TipoCultivo::when($ciclo_filtro, function($query, $ciclo) {
            return $query->where('ciclo', $ciclo);
        })->get();

        return view('tipos_cultivo.index', compact('tipos_cultivo', 'ciclo_filtro'));
    }

    ///API////
    public function apiGetTiposCultivo(){
        return TiposCultivoResource::collection(TipoCultivo::all());

    }
}
