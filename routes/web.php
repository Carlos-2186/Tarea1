<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComentariosController;

Route::get('/', function () {
    return view('welcome');
});
//url pretty
//url normal-> dominio.com/algo/?nommbre=juanito&edad=88
Route::get('/comentarios/datos/{nombre}/{edad}',
    [ComentariosController::class,'prueba'])->name('prueba');
//crud
Route::get('/comentarios',[ComentariosController::class,'index'])
    ->name('comentarios');
Route::get('/comentarios/create',[ComentariosController::class,'create'])
    ->name('comentario.create');
//
Route::post('/comentarios',[ComentariosController::class,'store'])
    ->name('comentario.store');
//
Route::get('/comentarios/edit/{id}',[ComentariosController::class,'edit'])
    ->name('comentario.edit');
//guardar
Route::put('/comentarios',[ComentariosController::class,'update'])
    ->name('comentario.udpate');
//borrar datos
Route::delete('/comentarios/{id}',[ComentariosController::class,'destroy'])
    ->name('comentario.destroy');

// Ruta para mostrar la lista de cursos
Route::get('/cursos', function () {
    $cursos = ['Matemáticas', 'Ciencias', 'Historia', 'Arte'];
    return view('cursos', ['cursos' => $cursos]);
});

// Ruta para la página "Acerca de"
Route::get('/acerca', function () {
    return view('acerca');
});