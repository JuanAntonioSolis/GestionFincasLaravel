<?php

namespace App\Http\Controllers;

use App\Http\Resources\ParcelaResource;
use App\Models\Finca;
use App\Models\Parcela;
use App\Models\TipoCultivo;
use Illuminate\Http\Request;

class ParcelaController extends Controller
{
    public function new($finca_id){
        $finca = Finca::findOrFail($finca_id);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $tipos_cultivo = TipoCultivo::all();

        return view('parcelas.new', compact('finca', 'tipos_cultivo'));
    }

    public function store(Request $request, $finca_id){

        $finca = Finca::findOrFail($finca_id);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $nombre = $request->input('nombre');
        $hectareas = $request->input('hectareas');
        $fecha_siembra = $request->input('fecha_siembra');
        $estado = $request->input('estado');
        $notas = $request->input('notas');
        $tipo_cultivos_id = $request->input('tipo_cultivos_id');

        Parcela::create([
            'nombre' => $nombre,
            'hectareas' => $hectareas,
            'fecha_siembra' => $fecha_siembra,
            'estado' => $estado,
            'notas' => $notas,
            'tipo_cultivos_id' => $tipo_cultivos_id,
            'finca_id' => $finca_id
        ]);

        return redirect()->route('fincas.show', $finca_id);

    }

    public function eliminar($parcela_id){
        $parcela = Parcela::findOrFail($parcela_id);

        if($parcela->finca->user_id != auth()->id()){
            abort(403);
        }

        $finca_id = $parcela->finca_id;

        $parcela->delete();

        return redirect()->route('fincas.show', $finca_id);
    }

    public function edit($parcela){
        $parcela = Parcela::findOrFail($parcela);

        if($parcela->finca->user_id != auth()->id()){
            abort(403);
        }

        $tipos_cultivo = TipoCultivo::all();

        return view('parcelas.edit', compact('parcela', 'tipos_cultivo'));
    }

    public function update(Request $request, $parcela_id){
        $parcela = Parcela::findOrFail($parcela_id);

        if($parcela->finca->user_id != auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'hectareas' => 'required|numeric|max:255',
            'fecha_siembra' => 'required|date',
            'estado' => 'required|string|max:255',
            'notas' => 'required|string|max:255',
            'tipo_cultivos_id' => 'required|max:255',
        ]);

        $parcela->update($validated);

        return redirect()->route('fincas.show', $parcela->finca_id);
    }

    ///////////////////////////////////////////////////////////////////////
    /// API
    ///////////////////////////////////////////////////////////////////////

    public function apiGetParcelasFinca($id){
        $finca = Finca::with('parcelas.tipo_cultivo')->findOrFail($id);

        // Verificar que la finca pertenece al usuario autenticado
        if($finca->user_id != auth()->id()){
            abort(403);
        }

        return ParcelaResource::collection($finca->parcelas);
    }

    public function apiNewParcela(Request $request){
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'finca_id' => 'required|exists:fincas,id',
            'tipo_cultivos_id' => 'required|exists:tipo_cultivos,id',
            'hectareas' => 'required|numeric|min:0',
            'fecha_siembra' => 'required|date',
            'estado' => 'required|in:en_cultivo,en_descanso,preparacion',
            'notas' => 'nullable|string|max:1000'
        ]);

        // Verificar que la finca pertenece al usuario autenticado
        $finca = Finca::findOrFail($validated['finca_id']);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $parcela = Parcela::create($validated);

        return response()->json([
            'message' => 'Parcela creada exitosamente',
            'data' => new ParcelaResource($parcela)
        ], 201);
    }

    public function apiUpdateParcela(Request $request, $id){
        $parcela = Parcela::findOrFail($id);

        // Verificar que la parcela pertenece a una finca del usuario autenticado
        if($parcela->finca->user_id != auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'tipo_cultivos_id' => 'required|exists:tipo_cultivos,id',
            'hectareas' => 'required|numeric|min:0',
            'fecha_siembra' => 'required|date',
            'estado' => 'required|in:en_cultivo,en_descanso,preparacion',
            'notas' => 'nullable|string|max:1000'
        ]);

        $parcela->update($validated);

        return response()->json([
            'message' => 'Parcela actualizada exitosamente',
            'data' => new ParcelaResource($parcela)
        ], 200);
    }

    public function apiDeleteParcela($id){
        $parcela = Parcela::findOrFail($id);

        // Verificar que la parcela pertenece a una finca del usuario autenticado
        if($parcela->finca->user_id != auth()->id()){
            abort(403);
        }

        $parcela->delete();

        return response()->json([
            'message' => 'Parcela eliminada exitosamente'
        ], 200);
    }
}
