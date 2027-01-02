<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
// Obtener notas por fecha en JSON (para el modal)
    public function index(Request $request)
    {
        $fecha = $request->query('fecha', now()->toDateString());

        $notas = AgendaEvento::where('user_id', Auth::id())
            ->whereDate('fecha', $fecha)
            ->orderBy('hora')
            ->get();

        return response()->json($notas);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
    {
        $data = $request->validate([
            'fecha' => ['required', 'date'],
            'hora' => ['nullable'],
            'titulo' => ['required', 'string', 'max:150'],
            'descripcion' => ['nullable', 'string'],
        ]);

        $data['user_id'] = Auth::id();

        AgendaEvento::create($data);

        return back()->with('success', 'Nota guardada en tu agenda.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evento $evento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evento $evento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evento $evento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evento $evento)
    {
        //
    }
}
