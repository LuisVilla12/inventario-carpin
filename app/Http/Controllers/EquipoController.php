<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Capturamos lo que el usuario escribió en el input llamado 'buscar'

        $buscar = $request->get('buscar');
        $confirmado = $request->get('confirmado');

        $equipos = Equipo::query()
            ->when($buscar, function ($query, $buscar) {
                return $query->where(function ($q) use ($buscar) {
                    $q->where('numero_serie', 'LIKE', "%{$buscar}%")
                        ->orWhere('marca', 'LIKE', "%{$buscar}%");
                });
            })
            ->when($confirmado !== null && $confirmado !== '', function ($query) use ($confirmado) {
                return $query->where('validado', $confirmado);
            })
            ->where('fecha_baja', '2000-02-02')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('equipos.index', [
            'equipos' => $equipos,
            'buscar' => $buscar,
            'confirmado' => $confirmado,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('equipos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre' => 'required|string|max:100',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'numero_serie' => 'required|string|max:100',
            'tipo' => 'required|integer',
            'procesador' => 'required|string|max:100',
            'ram' => 'required|integer',
            'tipo_ram' => 'required|integer',
            'almacenamiento' => 'required|integer',
            'almacenamiento_tipo' => 'required|integer',
        ]);
        $equipo = Equipo::create($request->all());
        $equipo->validado = 1; // Establecer el valor predeterminado de validado en 1
        $equipo->fecha_baja = '2000-02-02'; // Establecer el valor predeterminado de fecha_baja en '2000-02-02'
        $equipo->save();
        return redirect()->route('equipos.show', $equipo)->with('success', 'Equipo registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Equipo $equipo)
    {
        //
        $equipo = Equipo::findOrFail($equipo->id);
        return view('equipos.show', compact('equipo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Equipo $equipo)
    {
        $equipo = Equipo::findOrFail($equipo->id);
        return view('equipos.edit', compact('equipo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Equipo $equipo)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'marca' => 'required|string|max:100',
            'modelo' => 'required|string|max:100',
            'numero_serie' => 'required|string|max:100',
            'tipo' => 'required|integer',
            'procesador' => 'required|string|max:100',
            'ram' => 'required|integer',
            'tipo_ram' => 'required|integer',
            'almacenamiento' => 'required|integer',
            'almacenamiento_tipo' => 'required|integer',
        ]);
        $equipo = Equipo::findOrFail($equipo->id);
        $equipo->update($request->all());
        return redirect()->route('equipos.show', $equipo)->with('success', 'Equipo actualizado correctamente');
        // return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Equipo $equipo)
    {
        //
        $equipo = Equipo::findOrFail($equipo->id);
        //ELiminar licencias asociadas al equipo antes de eliminar el equipo
        $equipo->licencias()->delete();
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado correctamente');
    }
}
