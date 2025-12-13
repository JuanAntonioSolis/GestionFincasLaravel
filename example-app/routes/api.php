<?php

use App\Http\Controllers\FincaController;
use App\Http\Controllers\ParcelaController;
use App\Http\Controllers\TiposCultivoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//RUTA PARA GENERAR TOKEN //////////////////////////////////////////////////////////////////
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    //Comprobar credenciales
    if (!Auth::attempt($credentials)) {
        abort(401);
    }

    $token = Auth::user()->createToken('my-app-token')->plainTextToken;

    return response()->json(['token' => $token, 'user' => Auth::user()]);
});

//RUTAS PROTEGIDAS /////////////////////////////////////////////////////////////////////////
Route::middleware(['auth:sanctum'])->group(function () {

    /////////FINCAS/////////////////
    //Fincas del usuario autenticado
    Route::get('/fincas', [FincaController::class, 'apiGetFincas']);

    //Finca en detalle con sus parcelas
    Route::get('/fincas/{id}', [FincaController::class, 'apiShowFinca']);

    //Crear una finca
    Route::post('/fincas', [FincaController::class, 'apiNewFinca']);

    //Update finca
    Route::put('/fincas/{id}', [FincaController::class, 'apiUpdateFinca']);

    //Delete finca
    Route::delete('/fincas/{id}', [FincaController::class, 'apiDeleteFinca']);

    /////////PARCELAS/////////////////

    //Parcelas de una finca especifica
    Route::get('/fincas/{id}/parcelas', [ParcelaController::class, 'apiGetParcelasFinca']);

    //Nueva paracela
    Route::post('/parcelas', [ParcelaController::class, 'apiNewParcela']);

    //Update parcela
    Route::put('/parcelas/{id}', [ParcelaController::class, 'apiUpdateParcela']);

    //Delete parcela
    Route::delete('/parcelas/{id}', [ParcelaController::class, 'apiDeleteParcela']);

    //Get tipos de cultivo
    Route::get('/tipos-cultivo', [TiposCultivoController::class, 'apiGetTiposCultivo']);




});
