<?php

namespace App\Http\Controllers;

use App\Http\Resources\FincaResource;
use App\Models\Finca;
use App\Models\Parcela;
use Illuminate\Http\Request;

class FincaController extends Controller
{
    //Obtener lista de fincas del usuario autenticado
    public function index()
    {
        $user = auth()->user();
        $fincas = $user->fincas;

        return view('fincas.index', compact('fincas', 'user'));

    }

    public function new(){
        return view('fincas.new');
    }

    public function store(Request $request){
        $nombre = $request->input('nombre');
        $ubicacion = $request->input('ubicacion');
        $hectareas_totales = $request->input('hectareas_totales');
        $descripcion = $request->input('descripcion');

        Finca::create([
            'nombre' => $nombre,
            'ubicacion' => $ubicacion,
            'hectareas_totales' => $hectareas_totales,
            'descripcion' => $descripcion,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('mis-fincas');
    }

    public function eliminar($finca){
        $finca = Finca::findOrFail($finca);

        if($finca->user_id != auth()->id()){
            abort(403);
        } else{
            $finca->delete();
            return redirect()->route('mis-fincas');
        }
    }

    public function edit($finca){
        $finca = Finca::findOrFail($finca);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        return view('fincas.edit', compact('finca'));
    }

    public function update(Request $request, $finca){
        $finca = Finca::findOrFail($finca);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
            'hectareas_totales' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:1000'
        ]);

        $finca->update($validated);

        return redirect()->route('mis-fincas');
    }

    public function show($finca){
        $finca = Finca::with('parcelas.tipo_cultivo')->findOrFail($finca);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        return view('fincas.show', compact('finca'));
    }

    ///////////////////////////////////////////////////////////////////////
    /// API
    ///////////////////////////////////////////////////////////////////////

    public function apiGetFincas(){
        // Obtener solo las fincas del usuario autenticado
        $fincas = auth()->user()->fincas;

        return FincaResource::collection($fincas);
    }

    public function apiShowFinca($finca){
        $finca = Finca::with('parcelas.tipo_cultivo')->findOrFail($finca);

        if($finca->user_id != auth()->id()){
            abort(403);
        }

        return new FincaResource($finca);
    }

    public function apiNewFinca(Request $request){
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
            'hectareas_totales' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:1000'
        ]);

        $validated['user_id'] = auth()->id();

        $finca = Finca::create($validated);

        return $finca->toResource();
    }

    public function apiUpdateFinca(Request $request, $id){
        $finca = Finca::findOrFail($id);

        // Verificar que la finca pertenece al usuario autenticado
        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'ubicacion' => 'required|string|max:255',
            'hectareas_totales' => 'required|numeric|min:0',
            'descripcion' => 'nullable|string|max:1000'
        ]);

        $finca->update($validated);

        return $finca->toResource();
    }


    public function apiDeleteFinca($id){
        $finca = Finca::findOrFail($id);

        // Verificar que la finca pertenece al usuario autenticado
        if($finca->user_id != auth()->id()){
            abort(403);
        }

        $finca->delete();

        return response()->json(['mensaje' => 'Finca eliminada','finca' => $finca->toResource()]);

    }


}
