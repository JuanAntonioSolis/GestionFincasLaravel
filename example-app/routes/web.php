<?php

use App\Http\Controllers\FincaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParcelaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Rutas protegidas con autenticación middleware auth
Route::middleware(['auth'])->group(function(){

    //Una vez logueado o registrado
    Route::get('/home',function(){
        return view('home');
    })->name('home');

    //Mostrar fincas del usuario autenticado
    Route::get('/mis-fincas',[FincaController::class,'index'])->name('mis-fincas');

    //Mostrar formulario nueva finca
    Route::get('/nueva-finca',[FincaController::class,'new'])->name('nueva-finca');

    //Mostrar detalle de cada finca con sus parcelas
    Route::get('/fincas/{finca}', [FincaController::class, 'show'])->name('fincas.show');

    //Almacenar nueva finca
    Route::post('/fincas', [FincaController::class, 'store'])->name('fincas.store');

    //Eliminar finca
    Route::get('/fincas/{finca}/eliminar', [FincaController::class, 'eliminar'])->name('fincas.eliminar');

    //Mostrar formulario editar finca
    Route::get('/fincas/{finca}/edit',[FincaController::class,'edit'])->name('fincas.edit');

    //Actualizar finca
    Route::post('/fincas/{finca}', [FincaController::class, 'update'])->name('fincas.update');

    //Mostrar formulario nueva parcela
    Route::get('/fincas/{finca}/parcelas/new', [ParcelaController::class,'new'])->name('parcelas.new');

    //Almacenar nueva parcela
    Route::post('/fincas/{fincas}/parcelas', [ParcelaController::class, 'store'])->name('parcelas.store');

    //Eliminar una parcela
    Route::get('/parcelas/{parcela}/eliminar', [ParcelaController::class, 'eliminar'])->name('parcelas.eliminar');

    //Mostrar formulario editar parcela
    Route::get('/parcelas/{parcela}/edit',[ParcelaController::class,'edit'])->name('parcelas.edit');

    //Actualizar parcela
    Route::post('/parcelas/{parcela}', [ParcelaController::class, 'update'])->name('parcelas.update');

    //Mostrar catálogo de tipos de cultivo
    Route::get('/tipos-cultivo', [\App\Http\Controllers\TiposCultivoController::class, 'index'])->name('tipos-cultivo');

    Route::get('/home', [HomeController::class, 'index'])->name('home');

});
