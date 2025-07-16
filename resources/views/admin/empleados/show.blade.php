@extends('layouts.admin')

@section('title', 'Detalles del Empleado')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Detalles del Empleado</h2>

    <div class="mb-3">
        <strong>Nombre:</strong> {{ $empleado->nombre }}
    </div>

    <div class="mb-3">
        <strong>Cargo:</strong> {{ $empleado->cargo }}
    </div>

    <div class="mb-3">
        <strong>Teléfono:</strong> {{ $empleado->telefono }}
    </div>

    <div class="mb-3">
        <strong>Correo electrónico:</strong> {{ $empleado->email }}
    </div>

    <div class="mb-3">
        <strong>Estado:</strong> {{ ucfirst($empleado->estado) }}
    </div>

    <a href="{{ route('admin.empleados.edit', $empleado) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('admin.empleados.index') }}" class="btn btn-secondary">Volver a la lista</a>
</div>
@endsection
