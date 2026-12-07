<?php

namespace App\Http\Controllers;

use App\Models\Arrendamiento;
use App\Models\Equipo;
use App\Models\ArrendamientoAsignacion;
use Illuminate\Http\Request;

class ArrendamientoAsignacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Arrendamiento $arrendamiento)
    {
        $equipos=Equipo::all();
        return view('arrendamientoAsignacion.create', compact('arrendamiento', 'equipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'arrendamiento_id' => 'required',
            'equipo_id' => 'required|exists:equipos,id',
        ]);
        ArrendamientoAsignacion::create($request->all());
        return redirect()->route('arrendamientos.index')->with('success', 'Asignación de arrendamiento creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ArrendamientoAsignacion $arrendamientoAsignacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ArrendamientoAsignacion $arrendamientoAsignacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ArrendamientoAsignacion $arrendamientoAsignacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arrendamiento $arrendamiento, ArrendamientoAsignacion $arrendamientoAsignacion)
    {
        $arrendamientoAsignacion->delete();
        return redirect()->route('arrendamientos.show', $arrendamiento)->with('success', 'Asignación de arrendamiento eliminada exitosamente.');
    }
}
