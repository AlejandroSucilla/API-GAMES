<?php

namespace App\Http\Controllers\Api;
use Illuminate\Validation\Rule;
use App\Models\Personaje;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


class PersonajeController extends Controller
{
    public function index(Request $request)
    {


        $query=Personaje::query();
        if ($request->filled('especie')) {
            $query->where('especie', 'like', '%' . $request->especie . '%');
        }
        if ($request->filled('camps')) {
            $camps = explode(',', $request->camps);
            $query->select($camps);
        }
        // 5. ORDENACIÓ: Permetre triar el camp i l'ordre (asc/desc)
        $sortField = $request->get('ordenar_per', 'nom');
        $sortOrder = $request->get('ordre', 'asc');
        $query->orderBy($sortField, $sortOrder);
        return response()->json($query->get(), 200);

    }
    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'ano_aparicion' => 'required|integer'
        ]);
        $personaje = Personaje::create($request->all());


        // 3. Resposta 201 (Creat)
        return response()->json($personaje, 201);
    }

    /**
     * Display the specified resource.
     */
        public function show($id) {
            $personaje = Personaje::find($id);

        if (!$personaje) {
            return response()->json(['message' => 'Personaje no trobat'], 404);
        }
        return response()->json($personaje, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $personaje = Personaje::find($id);


        if (!$personaje) {
            return response()->json(['message' => 'Personaje no actualizado'], 404);
        }
        $request->validate([
            'nom' => 'required|string|max:255',
            'ano_aparicion' => 'required|integer'
        ]);

        $personaje ->update($request->all());
        return $personaje;
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $personaje = Personaje::find($id);
        if (!$personaje) {
            return response()->json(['message' => 'Game no trobat'], 404);
        }


        return Personaje::destroy($id);
    }
   }
