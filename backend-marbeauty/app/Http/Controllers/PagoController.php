<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        return Pago::all();
    }

    public function store(Request $request)
{
    try {
        $pago = Pago::create($request->all());
        return response()->json($pago, 201);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function show(Pago $pago)
    {
        return $pago;
    }

    public function update(Request $request, Pago $pago)
    {
        $pago->update($request->all());
        return $pago;
    }

    public function destroy(Pago $pago)
    {
        $pago->delete();
        return response()->json(['mensaje'=>'Pago eliminado']);
    }
}
