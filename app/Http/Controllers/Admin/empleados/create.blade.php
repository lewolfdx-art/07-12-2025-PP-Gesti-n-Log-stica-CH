@extends('layouts.admin')

@section('title', 'Registrar Empleado')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold text-success mb-4"><i class="bi bi-person-plus-fill me-2"></i>Registrar Nuevo Empleado</h2>

    <form action="{{ route('admin.empleados.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre completo</label>
            <input type="text" name="nombre" id="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="cargo" class="form-label">Cargo</label>
            <input type="text" name="cargo" id="cargo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" name="email" id="email" class="form-control">
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Empleado</button>
        <a href="{{ route('admin.empleados.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
