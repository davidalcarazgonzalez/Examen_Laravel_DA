@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Detalle de categoría</h1>

    <div class="card mb-3">
        <div class="card-body">
            <p><strong>ID:</strong> {{ $categoria->id }}</p>
            <p><strong>Nombre:</strong> {{ $categoria->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $categoria->descripcion ?? 'Sin descripción' }}</p>
            <p><strong>Prioridad:</strong> {{ $categoria->prioridad }}</p>
            <p><strong>Activa:</strong> {{ $categoria->activo ? 'Sí' : 'No' }}</p>
        </div>
    </div>

    <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-warning">Editar</a>
    <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver al listado</a>
@endsection
