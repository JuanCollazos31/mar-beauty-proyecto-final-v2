<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Mostrar todos los clientes
     */
    public function index()
    {
        return Cliente::all();
    }

    /**
     * Guardar nuevo cliente
     */
    public function store(Request $request)
    {
        $cliente = Cliente::create([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'email' => $request->email
        ]);

        return response()->json($cliente, 201);
    }

    /**
     * Mostrar un cliente específico
     */
    public function show(string $id)
    {
        return Cliente::findOrFail($id);
    }

    /**
     * Actualizar cliente
     */
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->update([
            'nombre' => $request->nombre,
            'telefono' => $request->telefono,
            'email' => $request->email
        ]);

        return response()->json($cliente);
    }

    /**
     * Eliminar cliente
     */
    public function destroy(string $id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return response()->json([
            "mensaje" => "Cliente eliminado"
        ]);
    }
}