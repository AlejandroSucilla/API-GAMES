<?php

namespace App\Http\Controllers\Api;
use App\Models\Plataforma;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;


class PlataformaController extends Controller
{
    #[OA\Get(
        path: "/api/plataformas",
        summary: "Llistar totes les plataformes",
        tags: ["Plataformes"],
        responses: [
            new OA\Response(response: 200, description: "Llista de plataformes")
        ]
    )]

    public function index()
    {
        return response()->json(Plataforma::all(),200);
    }

    /**
     * Store a newly created resource in storage.
     */

    #[OA\Post(
        path: "/api/plataformas",
        summary: "Crear una nova plataforma",
        tags: ["Plataformes"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nom"],
                properties: [
                    new OA\Property(property: "nom", type: "string", example: "Nintendo Switch")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Plataforma creada"),
            new OA\Response(response: 422, description: "Error de validació")
        ]
    )]
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $plataforma = Plataforma::create($request->all());

        // 3. Resposta 201 (Creat)
        return response()->json($plataforma, 201);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Get(
        path: "/api/plataformas/{id}",
        summary: "Obtenir una plataforma per ID",
        tags: ["Plataformes"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Dades de la plataforma"),
            new OA\Response(response: 404, description: "No trobada")
        ]
    )]
    public function show($id) {
        $plataforma = Plataforma::find($id);

        if (!$plataforma) {
            return response()->json(['message' => 'plataforma no trobat'], 404);
        }
        return response()->json($plataforma, 200);
    }

    public function destroy(string $id)
    {
        $plataforma = Plataforma::find($id);
        if (!$plataforma) {
            return response()->json(['message' => 'Plataforma no trobat'], 404);
        }

        return Plataforma::destroy($id);

    }
}
