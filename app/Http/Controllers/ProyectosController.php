<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Proyectos;
use Illuminate\Http\Request;

class ProyectosController extends Controller
{
    public function index()
    {
        $proyectos = DB::table('proyectos')->orderBy('id')->get();
        return view('projects.index', ['proyectos' => $proyectos]);
    }

    public function create()
    {
        return view('projects.new');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:255',
            'descripcion' => 'required'
        ]);

        Proyectos::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto creado correctamente.');
    }

    public function show(Proyectos $proyectos)
    {
        //
    }

    public function edit($id)
    {
        $proyecto = Proyectos::find($id);
        if (!$proyecto) {
            return redirect()->route('projects.index')
                ->withErrors(['error' => 'El proyecto no existe.']);
        }

        return view('projects.update', compact('proyecto'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre'      => 'required|max:255',
            'descripcion' => 'required'
        ]);

        $proyecto = Proyectos::findOrFail($id);
        $proyecto->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
        ]);

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto actualizado satisfactoriamente.');
    }

    public function destroy($id)
    {
        $proyecto = Proyectos::findOrFail($id);
        $proyecto->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Proyecto eliminado exitosamente.');
    }

    public function showDelete($id)
    {
        $proyecto = Proyectos::find($id);
        if (!$proyecto) {
            return redirect()->route('projects.index')
                ->withErrors(['error' => 'El proyecto no existe.']);
        }

        return view('projects.delete', compact('proyecto'));
    }
}
