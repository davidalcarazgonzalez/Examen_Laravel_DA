@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Crear categoría</h1>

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

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>
            <input type="text" name="nombre" id="nombre"
                   value="{{ old('nombre') }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea name="descripcion" id="descripcion"
                      class="form-control"
                      rows="3">{{ old('descripcion') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="prioridad" class="form-label">Prioridad *</label>
            <input type="number" name="prioridad" id="prioridad"
                   value="{{ old('prioridad', 1) }}"
                   class="form-control" min="1" max="10" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Activa *</label>
            <select name="activo" class="form-select" required>
                <option value="1" {{ old('activo', 1) == 1 ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ old('activo') === '0' ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
    </form>
@endsection
