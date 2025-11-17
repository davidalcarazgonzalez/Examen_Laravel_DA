@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Listado de categorías</h1>
        <a href="{{ route('categorias.create') }}" class="btn btn-primary">
            Nueva categoría
        </a>
    </div>

    @if($categorias->isEmpty())
        <p>No hay categorías registradas.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Prioridad</th>
                <th>Activa</th>
                <th>Acciones</th>
            </tr>
            </thead>
            <tbody>
            @foreach($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id }}</td>
                    <td>
                        <a href="{{ route('categorias.show', $categoria) }}">
                            {{ $categoria->nombre }}
                        </a>
                    </td>
                    <td>{{ $categoria->prioridad }}</td>
                    <td>{{ $categoria->activo ? 'Sí' : 'No' }}</td>
                    <td>
                        <a href="{{ route('categorias.edit', $categoria) }}"
                           class="btn btn-sm btn-warning">Editar</a>

                        <form action="{{ route('categorias.destroy', $categoria) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('¿Seguro que quieres eliminar esta categoría?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" type="submit">
                                Borrar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
@endsection
