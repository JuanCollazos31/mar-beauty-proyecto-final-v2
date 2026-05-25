<?php

namespace App\Http\Controllers;

use App\Models\Servicio;
use Illuminate\Http\Request;

class ServicioController extends Controller
{
    public function index()
    {
        return Servicio::all();
    }

    public function store(Request $request)
    {
        $servicio = Servicio::create($request->all());
        return response()->json($servicio, 201);
    }

    public function show(Servicio $servicio)
    {
        return $servicio;
    }

    public function update(Request $request, Servicio $servicio)
    {
        $servicio->update($request->all());
        return $servicio;
    }

    public function destroy(Servicio $servicio)
    {
        $servicio->delete();
        return response()->json(['mensaje'=>'Servicio eliminado']);
    }
}