<?php

namespace App\Http\Controllers;

use App\Models\Expediente;
use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expedientes = Expediente::all();
        return view('expedientes.index', compact('expedientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('expedientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'numero_expediente' => 'required',
        'descripcion'       => 'required',
        'estado'            => 'required',
        'fecha_apertura'    => 'required|date',
    ]);

    Expediente::create($request->only([
        'numero_expediente',
        'descripcion',
        'estado',
        'fecha_apertura'
    ]));
return redirect()->route('expedientes.index')
    ->with('success', 'Expediente creado correctamente.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $expediente = Expediente::findOrFail($id);
        return view('expedientes.edit', compact('expediente'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
{
    $expediente = Expediente::findOrFail($id);

    $expediente->update([
        'numero_expediente' => $request->numero_expediente,
        'descripcion' => $request->descripcion,
        'estado' => $request->estado,
        'fecha_apertura' => $request->fecha_apertura,
    ]);

    return redirect()->route('expedientes.index')
    ->with('success', 'Expediente actualizado correctamente.');
}

    /**
     * Remove the specified resource from storage.
     */
 public function destroy($id)
{
    $expediente = Expediente::findOrFail($id);
    $expediente->delete();

 return redirect()->route('expedientes.index')
    ->with('success', 'Expediente eliminado correctamente.');
}
}