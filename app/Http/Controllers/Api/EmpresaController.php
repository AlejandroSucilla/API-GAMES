<?php

namespace App\Http\Controllers\Api;
use App\Models\Empresa;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmpresaController extends Controller
{
    public function index()
    {
        return Empresa::all();

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'nacionalitat' => 'required|string|max:255'
        ]);

        $empresa = Empresa::create($request->all());

        // 3. Resposta 201 (Creat)
        return response()->json($empresa, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id) {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return response()->json(['message' => 'Empresa no trobat'], 404);
        }
        return response()->json($empresa, 200);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $empresa = Empresa::find($id);

        if (!$empresa) {
            return response()->json(['message' => 'Empresa no actualizada'], 404);
        }
        $request->validate([
            'nom' => 'required|string|max:255',
            'nacionalitat' => 'required|string|max:255'

        ]);

        $empresa->update($request->all());
        return $empresa;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $empresa = Empresa::find($id);
        if (!$empresa) {
            return response()->json(['message' => 'Empresa no trobat'], 404);
        }

        return Empresa::destroy($id);

    }

}
