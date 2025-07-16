<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DocenteController extends Controller
{
    public function index(){
        return "Bienvenido al registro de todos los docentes.";
    }
    public function register(){
        return "En esta página podrás registrar un docente.";
    }
    public function code($dni){
        return "Perfil del docente con código: $dni";
    }
}
