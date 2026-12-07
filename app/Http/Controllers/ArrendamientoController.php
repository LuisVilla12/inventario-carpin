<?php

namespace App\Http\Controllers;

use App\Models\Arrendamiento;
use Illuminate\Http\Request;

class ArrendamientoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $arrendamientos = Arrendamiento::all();
        return view("arrendamiento.index", compact("arrendamientos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("arrendamiento.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_arrendamiento' => 'required|date',
            'fecha_devolucion' => 'required|date',
        ]);

        Arrendamiento::create($request->all());

        return redirect()->route('arrendamientos.index')->with('success', 'Arrendamiento registrado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Arrendamiento $arrendamiento)
    {
        $arrendamiento = Arrendamiento::findOrFail($arrendamiento->id);
        // CARGAR modelos
        $arrendamiento->load('asignaciones.equipo.asignado.colaborador');
        return view('arrendamiento.show', compact('arrendamiento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Arrendamiento $arrendamiento)
    {
        $arrendamiento = Arrendamiento::findOrFail($arrendamiento->id);
        return view('arrendamiento.edit', compact('arrendamiento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Arrendamiento $arrendamiento)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha_arrendamiento' => 'required|date',
            'fecha_devolucion' => 'required|date',
        ]);

        $arrendamiento->update($request->all());

        return redirect()->route('arrendamientos.index')->with('success', 'Arrendamiento actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Arrendamiento $arrendamiento)
    {
        $arrendamiento->delete();
        return redirect()->route('arrendamientos.index')->with('success', 'Arrendamiento eliminado exitosamente.');
    }
}
