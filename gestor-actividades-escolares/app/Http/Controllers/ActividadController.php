<?php

namespace App\Http\Controllers;

use App\Models\Actividad;
use Illuminate\Http\Request;


class ActividadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actividades = Actividad::all();
        return view('actividades.index', compact('actividades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('actividades.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'requiered',
            'descripcion' => 'requiered',
            'dia_semana' => 'required',
            'horario' => 'required'
        ]);

        Acividad::create($request->all());
        return redirect()->route('actividad.index')->with('success', 'Actividad creada');
    }

    /**
     * Display the specified resource.
     */
    public function show(Actividades $actividad)
    {
        return view('actividades.show' ,compact('actividad'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Actividad $actividad)
    {
        return view('actividades.edit' ,compact('actividad'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Actividad $actividad)
    {
        request->validete([
            'nombre' =>'request',
            'dia_semana' =>'request',
            'horario' =>'request'
        ]);

        $actividad->update($request->all());
        return redirect()->route('actividades.index')->wist('success', 'Actividad actualizada');
    }
     

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Actividad $actividad)
    {
        $actividad->delete();
        return redirect()->route('actividades.index')->with('success', 'Actividad eliminada');

    }


}
