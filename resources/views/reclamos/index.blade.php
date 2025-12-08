{{-- resources/views/reclamos/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Lista de Reclamos - Admin')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-2xl font-bold text-gray-800">
                    Libro de Reclamaciones 
                    <span class="text-sm font-normal text-gray-600">
                        ({{ $reclamos->count() }} registro{{ $reclamos->count() !== 1 ? 's' : '' }})
                    </span>
                </h2>
                <a href="{{ route('libro-reclamaciones.create') }}" 
                   class="text-sm text-[#b40000] hover:underline">
                    ← Ver formulario público
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mx-6 mt-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fecha</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Teléfono</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mensaje</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($reclamos as $reclamo)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-sm">
                                    {{ $reclamo->created_at->format('d/m/Y H:i') }}
                                    <br><small class="text-gray-500">{{ $reclamo->created_at->diffForHumans() }}</small>
                                </td>
                                <td class="px-6 py-4 text-sm font-medium">{{ $reclamo->nombre }}</td>
                                <td class="px-6 py-4 text-sm">{{ $reclamo->telefono }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $reclamo->email }}</td>
                                <td class="px-6 py-4 text-sm max-w-xs truncate">{{ Str::limit($reclamo->mensaje, 80) }}</td>
                                <td class="px-6 py-4 text-xs font-mono text-gray-500">{{ $reclamo->ip ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-gray-500">
                                    No hay reclamos registrados aún.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection