<?php

namespace App\Http\Controllers;

use App\Models\Reclamo;
use Illuminate\Http\Request;

class LibroReclamacionesController extends Controller
{
    public function index()
    {
        $reclamos = Reclamo::latest()->get();
        return view('reclamos.index', compact('reclamos'));
    }

    public function create()
    {
        return view('reclamos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'mensaje' => 'required|string|min:10',
        ]);

        Reclamo::create($request->all());

        return redirect()->route('libro-reclamaciones.index')->with('success', 'Reclamo registrado.');
    }
}
