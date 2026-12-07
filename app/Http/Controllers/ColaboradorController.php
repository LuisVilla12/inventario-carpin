<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;

class ColaboradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Capturamos lo que el usuario escribió en el input llamado 'buscar'

$buscar = $request->get('buscar');
$confirmado = $request->get('confirmado');

$colaboradores = Colaborador::query()
    ->when($buscar, function ($query, $buscar) {
        return $query->where(function ($q) use ($buscar) {
            $q->where('nombre', 'LIKE', "%{$buscar}%")
              ->orWhere('correo_electronico', 'LIKE', "%{$buscar}%");
        });
    })
    ->when($confirmado !== null && $confirmado !== '', function ($query) use ($confirmado) {
        return $query->where('validado', $confirmado);
    })
    ->orderBy('id', 'desc')
    ->paginate(15)
    ->withQueryString();

return view("colaborador.index", compact(
    "colaboradores",
    "buscar",
    "confirmado"
));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("colaborador.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'puesto' => 'required|string|max:100',
            'telefono' => 'required|string|max:10',
            'tipo' => 'required|string|max:15',
            'usuario' => 'required|string|max:30',
            'usuario_contrasena' => 'required|string|max:30',
            'correo_electronico' => 'required|string|max:100',
        ]);
        Colaborador::create($request->all());
        return redirect()->route('colaboradores.index')->with('success', 'Colaborador registrado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Colaborador $colaborador)
    {
        $colaborador = $colaborador->find($colaborador->id);
        return view('colaborador.show', compact('colaborador'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Colaborador $colaborador)
    {
        $colaborador = $colaborador->find($colaborador->id);
        return view('colaborador.edit', compact('colaborador'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Colaborador $colaborador)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'puesto' => 'required|string|max:100',
            'telefono' => 'required|string|max:10',
            'tipo' => 'required|string|max:15',
            'usuario' => 'required|string|max:30',
            'usuario_contrasena' => 'required|string|max:30',
            'correo_electronico' => 'required|string|max:100',
        ]);
        $colaborador->update($request->all());
        return redirect()->route('colaboradores.index')->with('success', 'Colaborador actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Colaborador $colaborador)
    {
        $colaborador->delete();
        return redirect()->route('colaboradores.index')->with('success', 'Colaborador eliminado exitosamente');
    }
}
