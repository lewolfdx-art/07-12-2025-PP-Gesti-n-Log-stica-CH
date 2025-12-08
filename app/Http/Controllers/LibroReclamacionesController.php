<?php

namespace App\Http\Controllers;

use App\Models\Reclamo;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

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
        $validated = $request->validate([
            'nombre'       => 'required|string|max:100',
            'dni'          => 'required|string|size:8',
            'domicilio'    => 'required|string|max:200',
            'telefono'     => 'required|numeric|digits:9',
            'email'        => 'required|email:rfc,dns|max:100',
            'tipo_bien'    => 'required|in:producto,servicio',
            'tipo_reclamo' => 'required|in:reclamo,queja',
            'mensaje'      => 'required|string|min:10|max:2000',
            'firma'        => 'required|string',
        ]);

        // Guardar el reclamo
        $reclamo = Reclamo::create([
            'nombre'       => $validated['nombre'],
            'dni'          => $validated['dni'],
            'domicilio'    => $validated['domicilio'],
            'telefono'     => $validated['telefono'],
            'email'        => $validated['email'],
            'tipo_bien'    => $validated['tipo_bien'],
            'tipo_reclamo' => $validated['tipo_reclamo'],
            'mensaje'      => $validated['mensaje'],
            'firma'        => $validated['firma'],
            'ip'           => $request->ip(),
        ]);

        // Mensaje + el ID del reclamo para que el JS lo use
        return redirect()->back()
            ->with('success', '¡Gracias! Tu reclamo ha sido registrado correctamente. Tu hoja se descargará en 5 segundos...')
            ->with('reclamo_id', $reclamo->id);
    }

    // Ruta para descargar el PDF (llamada por JavaScript después de 5 segundos)
    public function generarPdf($id)
    {
        $reclamo = Reclamo::findOrFail($id);

        $pdf = Pdf::loadView('reclamos.pdf', compact('reclamo'));
        $pdf->setPaper('A4');

        return $pdf->download('Hoja-Reclamacion-' . str_pad($reclamo->id, 9, '0', STR_PAD_LEFT) . '-' . date('Y') . '.pdf');
    }
}