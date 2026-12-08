<?php

namespace App\Http\Controllers;

use App\Models\Asignacion;
use App\Models\Colaborador;
use App\Models\Equipo;
use Illuminate\Http\Request;

class AsignacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $asignacions = Asignacion::where("estado","=","Asignado")->get();
        return view("asignacion.index", ['asignaciones' => $asignacions]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $colaboradores = Colaborador::orderBy('nombre', 'ASC')->get();
        $equipos = Equipo::orderBy('numero_serie', 'ASC')->get();
        return view('asignacion.create', compact('colaboradores', 'equipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'colaborador_id' => 'required|exists:colaboradors,id',
            'equipo_id' => 'required|exists:equipos,id',
        ]);
        Asignacion::create($request->all());
        return redirect()->route('asignaciones.index')->with('success','Asignación registrada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asignacion $asignacion)
    {
        //
        $asignacion->load('colaborador', 'equipo');
        return view('asignacion.show', compact('asignacion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asignacion $asignacion)
    {
        //
        $asignacion->load('colaborador', 'equipo');
        return view('asignacion.edit', compact('asignacion'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asignacion $asignacion)
    {
        $asignacion->update($request->only(['estado']));
        return redirect()->route('asignaciones.show', $asignacion->id)->with('success','Asignación actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Asignacion $asignacion)
    {
        //
        $asignacion->delete();
        return redirect()->route('asignaciones.index')->with('success', 'Asignación eliminada correctamente');
    }
}
