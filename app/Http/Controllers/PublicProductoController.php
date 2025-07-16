<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicProductoController extends Controller
{
    public function index()
    {
        return view('productos.index'); // ya tienes esta vista
    }
}
