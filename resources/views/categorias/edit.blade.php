@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Editar categoría</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Ups...</strong> Revisa los campos marcados.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre"
                   value="{{ old('nombre', $categoria->nombre) }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion"
                      class="form-control"
                      rows="3">{{ old('descripcion', $categoria->descripcion) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="prioridad" class="form-label">Prioridad *</label>
            <input type="number" name="prioridad" id="prioridad"
                   value="{{ old('prioridad', $categoria->prioridad) }}"
                   class="form-control" min="1" max="10" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Activa *</label>
            <select name="activo" class="form-select" required>
                <option value="1" {{ old('activo', $categoria->activo) ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('activo', $categoria->activo) ? '' : 'selected' }}>No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
