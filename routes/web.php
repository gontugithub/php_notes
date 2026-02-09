<?php

use App\Http\Controllers\TestController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;





Route::get('formulario', [TestController::class, 'createForm'])->name('formulario.crear');

Route::post('formulario', [TestController::class, 'storeForm'])->name('usuario-formulario');






Route::get('user_form', [UserController::class, 'createUserForm'])->name('formulario-user.crear');
Route::post('user_form', [UserController::class,'saveUser'])->name('user.store');
Route::put('user_form', [UserController::class, 'updateUser'])->name('user.update');
Route::delete('user_form', [UserController::class,'deleteUser'])->name('user.delete');





// Route::post('formulario', function(Request $request){ 
//     /* dd($request); */
//     return "nombre: " .$request->get('nombre'); 
// })->name('mi-formulario')