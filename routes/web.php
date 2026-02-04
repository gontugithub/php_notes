<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;





Route::get('formulario', [TestController::class, 'createForm'])->name('formulario.crear');

Route::post('formulario', [TestController::class, 'storeForm'])->name('usuario-formulario');





// Route::post('formulario', function(Request $request){ 
//     /* dd($request); */
//     return "nombre: " .$request->get('nombre'); 
// })->name('mi-formulario');