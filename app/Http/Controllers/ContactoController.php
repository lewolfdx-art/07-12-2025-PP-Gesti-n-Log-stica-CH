<?php

// app/Http/Controllers/ContactoController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ContactoController extends Controller
{
    public function store(Request $request)
    {
        // Validación exacta como la que pediste
        $validated = $request->validate([
            'nombre'   => 'required|string|max:100',
            'email'    => 'required|email:rfc,dns|max:100',
            'telefono' => 'required|numeric|digits:9', // solo 9 dígitos (Perú)
            'mensaje'  => 'required|string|min:10|max:2000',
        ]);

        // Guardar en la base de datos (tabla simple)
        DB::table('contactos')->insert([
            'nombre'   => $validated['nombre'],
            'email'    => $validated['email'],
            'telefono' => $validated['telefono'],
            'mensaje'  => $validated['mensaje'],
            'ip'       => $request->ip(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);

        // Opcional: enviar correo al administrador
        // Mail::to('ventas@tuempresa.com')->send(new \App\Mail\ContactoRecibido($validated));

        return redirect()->back()->with('success', '¡Gracias! Tu mensaje ha sido enviado correctamente. Un asesor se comunicará contigo pronto.');
    }
}