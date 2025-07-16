@extends('layouts.admin')

@section('title', isset($vehiculo) ? 'Editar Vehículo' : 'Registrar Vehículo')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold text-primary mb-4">
        <i class="bi bi-pencil-square me-2"></i> Editar Vehículo
    </h2>

    <form method="POST" action="{{ route('admin.vehiculos.update', $vehiculo) }}">
        @csrf
        @method('PUT')
        @include('admin.vehiculos.form')
    </form>
</div>
@endsection
