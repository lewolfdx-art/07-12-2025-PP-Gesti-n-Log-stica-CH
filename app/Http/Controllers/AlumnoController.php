<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index(){
        return "Bienvenido al registro de todos los alumnos.";
    }
    public function register(){
        return "En esta página podrás registrar un nuevo alumno.";
    }
    public function alumno($dni){
        return "Perfil del alumno con DNI: $dni";
    }
}
