<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Pago;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        return Cita::with(['cliente', 'servicio'])->get();
    }

    public function store(Request $request)
{
    try {
        return Cita::create($request->all());
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ]);
    }
}
    public function show($id)
    {
        return Cita::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);
        $cita->update($request->all());
        return $cita;
    }

    public function destroy($id)
    {
        Cita::destroy($id);
        return response()->json(['mensaje' => 'Eliminado']);
    }

    public function pagar(Request $request, $id)
{
    $cita = Cita::findOrFail($id);

    // 1. crear pago
    $pago = Pago::create([
        'cita_id' => $cita->id,
        'monto' => $request->monto,
        'metodo_pago' => $request->metodo_pago,
        'fecha' => $request->fecha
    ]);

    // 2. actualizar estado de la cita
    $cita->estado = 'pagada';
    $cita->save();

    return response()->json([
        'mensaje' => 'Cita pagada correctamente',
        'cita' => $cita,
        'pago' => $pago
    ]);
}
}