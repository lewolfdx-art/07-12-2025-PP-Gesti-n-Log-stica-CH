<?php

namespace App\Http\Controllers;

use App\Models\Zona;
use Illuminate\Http\Request;

class AlcanceController extends Controller
{
    public function index()
    {
        $zonas = Zona::select('lat', 'lng', 'nombre')->get();
        return view('alcance.index', compact('zonas'));
    }

    public function create()
    {
        return view('alcance.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        Zona::create($request->only('nombre', 'lat', 'lng'));

        return redirect()->route('alcance.index')->with('success', 'Zona registrada exitosamente.');
    }
}
