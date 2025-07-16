@extends('layouts.admin')

@section('title', 'Lista de Empleados')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary"><i class="bi bi-people-fill me-2"></i>Empleados</h2>
        <a href="{{ route('admin.empleados.create') }}" class="btn btn-success">
            <i class="bi bi-person-plus-fill"></i> Registrar Nuevo Empleado
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Cargo</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($empleados as $empleado)
                <tr>
                    <td>{{ $empleado->nombre }}</td>
                    <td>{{ $empleado->cargo }}</td>
                    <td>{{ $empleado->email ?? '-' }}</td>
                    <td>{{ $empleado->telefono ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.empleados.edit', $empleado) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form action="{{ route('admin.empleados.destroy', $empleado) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este empleado?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
