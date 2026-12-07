<?php

namespace App\Http\Controllers;

use App\Models\Licencia;
use App\Models\Equipo;
use Illuminate\Http\Request;

class LicenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $licencias=Licencia::all();
        return view('licencia.index', compact('licencias') );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($equipo_id)
    {
        //
        $equipo_id=Equipo::findOrFail($equipo_id);
        return view('licencia.create', compact('equipo_id'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate( [
            'nombre' => 'required|string|max:100',
            'version' => 'required|string|max:100',
            'estatus' => 'required',
            'observaciones' => 'nullable|string|max:255',
            'equipo_id' => 'required|exists:equipos,id',
        ]);

        $Licencia=Licencia::create($request->all());
        return redirect()->route('equipos.show', $Licencia->equipo_id)->with('success','Licencia registrada exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Licencia $licencia)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Licencia $licencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Licencia $licencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Licencia $licencia)
    {
        //
    }
}
