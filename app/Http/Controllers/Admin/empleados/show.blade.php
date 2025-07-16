@extends('layouts.admin')

@section('title', 'Detalles del Empleado')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-info mb-4"><i class="bi bi-person-lines-fill me-2"></i>Detalles del Empleado</h2>

    <div class="card shadow">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $empleado->nombre }}</p>
            <p><strong>Cargo:</strong> {{ $empleado->cargo }}</p>
            <p><strong>Email:</strong> {{ $empleado->email ?? '—' }}</p>
            <p><strong>Teléfono:</strong> {{ $empleado->telefono ?? '—' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.empleados.index') }}" class="btn btn-secondary mt-4">Volver a la lista</a>
</div>
@endsection
