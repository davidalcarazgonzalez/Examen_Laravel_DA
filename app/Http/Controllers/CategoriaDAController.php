<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaDAController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('prioridad')->get();

        return view('categorias.index_DA', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'      => 'required|max:100|unique:categorias_DA,nombre',
            'descripcion' => 'nullable',
            'activo'      => 'required|boolean',
            'prioridad'   => 'required|integer|min:1|max:10',
        ]);

        Categoria::create($request->all());

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function show(Categoria $categoria)
    {
        return view('categorias.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categoria $categoria)
    {
        $request->validate([
            'nombre'      => 'required|max:100|unique:categorias_DA,nombre,' . $categoria->id,
            'descripcion' => 'nullable',
            'activo'      => 'required|boolean',
            'prioridad'   => 'required|integer|min:1|max:10',
        ]);

        $categoria->update($request->all());

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
}
