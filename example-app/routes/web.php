<?php
use App\Http\Controllers\DocenteController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\CursoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', HomeController::class);

Route::controller(CursoController::class)->group(function () {
    Route::get('cursos', 'index');
    Route::get('cursos/create', 'create');
    Route::get('cursos/{curso}', 'show');
});

Route::controller(AlumnoController::class)->group(function () {
    Route::get('alumnos', 'index');
    Route::get('alumnos/register', 'register');
    Route::get('alumnos/{dni}', 'alumno');
});

Route::controller(DocenteController::class)->group(function () {
    Route::get('docentes', 'index');
    Route::get('docentes/register', 'register');
    Route::get('docentes/{docente}', 'code');
});

Route::get('/', function () {
    return "Bienvenido a la página principal";
});

Route::get('cursos', function () {
    return "Bienvenido a la página de los cursos";
});


Route::get('matricula', function(){
    return "Aquí se realizará la matrícula de los cursos a llevar";
});

Route::get('cursos/{curso}/{categoria}', function ($curso,$categoria) {
    return "Bienvenido al curso: $curso, de la categoría: $categoria";
});

Route::get('cursos/{curso}/{categoria?}', function ($curso,$categoria = null) {
    if($categoria){
        return "Bienvenido al curso: $curso, de la categoría: $categoria";
    } else{
        return "Bienvenido al curso: $curso";
    }
});