@extends('layouts.admin')

@section('title', 'Registrar Vehículo')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold text-primary mb-4">
        <i class="bi bi-plus-circle me-2"></i> Registrar Nuevo Vehículo
    </h2>

    <form method="POST" action="{{ route('admin.vehiculos.store') }}">
        @csrf
        @include('admin.vehiculos.form')
    </form>
</div>
@endsection
