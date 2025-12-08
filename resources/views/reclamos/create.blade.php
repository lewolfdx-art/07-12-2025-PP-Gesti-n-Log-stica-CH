{{-- resources/views/reclamos/create.blade.php --}}
@extends('layouts.app')
@section('title', 'Libro de Reclamaciones - Concretera Huancayo')

@section('content')
<div class="max-w-3xl mx-auto py-12 px-4">
    <h2 class="text-3xl font-bold text-[#002366] mb-6 text-center">Libro de Reclamaciones</h2>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="bg-green-100 border-2 border-green-500 text-green-800 px-8 py-5 rounded-xl mb-8 text-center text-lg font-bold shadow-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-2 border-red-500 text-red-800 px-8 py-5 rounded-xl mb-8 text-center text-lg font-bold shadow-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white p-8 rounded-lg shadow-lg border">
        <form id="reclamo-form" action="{{ route('libro-reclamaciones.store') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="action" value="enviar">

            <!-- Todos tus campos (nombre, dni, domicilio, teléfono, email, tipo_bien, tipo_reclamo, mensaje, firma) -->
            <!-- ... (mantén todo lo que ya tienes) ... -->

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-medium text-gray-800 mb-1">Nombre completo *</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" placeholder="Juan Pérez Gómez"
                           class="w-full border @error('nombre') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>
                    @error('nombre') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-gray-800 mb-1">DNI / CE *</label>
                    <input type="text" name="dni" value="{{ old('dni') }}" placeholder="71234567" maxlength="8"
                           class="w-full border @error('dni') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>
                    @error('dni') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-800 mb-1">Domicilio *</label>
                <input type="text" name="domicilio" value="{{ old('domicilio') }}" placeholder="Jr. Amazonas 123, El Tambo, Huancayo"
                       class="w-full border @error('domicilio') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>
                @error('domicilio') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-medium text-gray-800 mb-1">Teléfono (9 dígitos) *</label>
                    <input type="text" name="telefono" value="{{ old('telefono') }}" placeholder="987654321" maxlength="9"
                           class="w-full border @error('telefono') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>
                    @error('telefono') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block font-medium text-gray-800 mb-1">Correo electrónico *</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="juan@example.com"
                           class="w-full border @error('email') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>
                    @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-800 mb-1">Tipo de bien contratado *</label>
                <div class="flex gap-8">
                    <label><input type="radio" name="tipo_bien" value="producto" {{ old('tipo_bien') == 'producto' ? 'checked' : '' }}> Producto</label>
                    <label><input type="radio" name="tipo_bien" value="servicio" {{ old('tipo_bien') == 'servicio' ? 'checked' : '' }} checked> Servicio</label>
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-800 mb-1">Tipo de disconformidad *</label>
                <div class="flex gap-8">
                    <label><input type="radio" name="tipo_reclamo" value="reclamo" {{ old('tipo_reclamo') == 'reclamo' ? 'checked' : '' }} checked> Reclamo</label>
                    <label><input type="radio" name="tipo_reclamo" value="queja" {{ old('tipo_reclamo') == 'queja' ? 'checked' : '' }}> Queja</label>
                </div>
            </div>

            <div>
                <label class="block font-medium text-gray-800 mb-1">Detalle del reclamo *</label>
                <textarea name="mensaje" rows="6" placeholder="Describa detalladamente su reclamo..."
                          class="w-full border @error('mensaje') border-red-500 @else border-gray-300 @enderror rounded px-4 py-3" required>{{ old('mensaje') }}</textarea>
                @error('mensaje') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block font-medium text-gray-800 mb-1 text-red-600">FIRMA DIGITAL (OBLIGATORIA) *</label>
                <canvas id="signature-pad" class="border-2 border-gray-400 rounded w-full" width="600" height="200" style="background:#f9f9f9;"></canvas>
                <input type="hidden" name="firma" id="firma-data" required>
                <div class="mt-2">
                    <button type="button" onclick="clearSignature()" class="text-sm text-red-600 underline">Borrar firma</button>
                    <span id="firma-error" class="text-red-500 text-sm ml-4 hidden">La firma es obligatoria</span>
                </div>
            </div>

            <!-- BOTÓN ÚNICO VERDE -->
            <div class="text-center pt-8">
                <button type="submit"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-6 px-16 rounded-xl shadow-2xl hover:shadow-2xl transition text-2xl">
                    Enviar Reclamo
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script de firma + descarga automática del PDF después de 5 segundos -->
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
<script>
    const canvas = document.getElementById('signature-pad');
    const signaturePad = new SignaturePad(canvas);
    const firmaInput = document.getElementById('firma-data');
    const firmaError = document.getElementById('firma-error');

    document.getElementById('reclamo-form').addEventListener('submit', function(e) {
        if (signaturePad.isEmpty()) {
            e.preventDefault();
            firmaError.classList.remove('hidden');
            return;
        }
        firmaInput.value = signaturePad.toDataURL();
    });

    function clearSignature() {
        signaturePad.clear();
        firmaError.classList.add('hidden');
    }

    // DESCARGA AUTOMÁTICA DESPUÉS DE 5 SEGUNDOS
    @if(session('success') && session('reclamo_id'))
        setTimeout(function() {
            const url = "{{ route('libro-reclamaciones.generar-pdf', ':id') }}".replace(':id', {{ session('reclamo_id') }});
            window.location.href = url;
        }, 5000);
    @endif
</script>
@endsection