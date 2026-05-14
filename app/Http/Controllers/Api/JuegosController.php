<?php


namespace App\Http\Controllers\Api;

use OpenApi\Attributes as OA;
use App\Http\Controllers\Controller;
use App\Models\Juegos;
use Illuminate\Http\Request;

#[OA\Get(
    path: "/api/juegos",
    summary: "Llistar tots els jocs",
    tags: ["Jocs"],
    responses: [
        new OA\Response(response: 200, description: "Llista de jocs obtinguda correctament"),
        new OA\Response(response: 401, description: "No autoritzat")
    ]
)]

class JuegosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Iniciamos la query cargando las relaciones necesarias
        $query = Juegos::with(['empresa', 'plataforma']);

        // 2. Filtros de búsqueda
        if ($request->filled('titulo')) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }

        if ($request->filled('precio')) {
            $query->where('precio', '<=', $request->precio);
        }

        if ($request->filled('empresa_id')) {
            $query->where('empresa_id', $request->empresa_id);
        }

        // 4. SELECCIÓ DE CAMPS: Permetre triar quines columnes volem
        if ($request->filled('camps')) {
            $camps = explode(',', $request->camps);
            $query->select($camps);
        }

        // 5. ORDENACIÓ: Permetre triar el camp i l'ordre (asc/desc)
        $sortField = $request->get('ordenar_per', 'id');
        $sortOrder = $request->get('ordre', 'asc');
        $query->orderBy($sortField, $sortOrder);

        // 4. Ejecución de la consulta y respuesta JSON
        return response()->json($query->get(), 200);
    }

    public function recents(){
        $juegos=Juegos::orderBy('created_at','desc')->take(5)->get();
        return response()->json($juegos,200);

        }
        /**
         * Store a newly created resource in storage.
         */
    #[OA\Post(
        path: "/api/juegos",
        summary: "Crear un nou joc",
        tags: ["Jocs"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["titulo", "fecha_salida", "precio"],
                properties: [
                    new OA\Property(property: "titulo", type: "string", example: "Joc d'exemple"),
                    new OA\Property(property: "fecha_salida", type: "string", format: "date", example: "2024-01-01"),
                    new OA\Property(property: "precio", type: "integer", example: 50)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Creat"),
            new OA\Response(response: 422, description: "Error de validació")
        ]
    )]
        public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'fecha_salida' => 'required|date',
            'precio' => 'required|integer|min:1'
        ]);


        $juegos = Juegos::create($request->all());


        // 3. Resposta 201 (Creat)
        return response()->json($juegos, 201);
    }


        /**
         * Display the specified resource.
         */
    #[OA\Get(
        path: "/api/juegos/{id}",
        summary: "Obtenir un joc per ID",
        tags: ["Jocs"],
        parameters: [
            new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Dades del joc"),
            new OA\Response(response: 404, description: "No trobat")
        ]
    )]

        public function show($id) {
        $juegos = Juegos::with('plataforma')->find($id);


        if (!$juegos) {
            return response()->json(['message' => 'Game no trobat'], 404);
        }
        return response()->json($juegos, 200);
    }




        /**
         * Update the specified resource in storage.
         */
        public function update(Request $request, string $id)
    {
        $juego = Juegos::find($id);


        if (!$juego) {
            return response()->json(['message' => 'Game no actualizado'], 404);
        }
        $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'fecha_salida' => 'sometimes|required|date',
            'precio' => 'sometimes|required|integer|min:1'
        ]);


        $juego->update($request->all());
        return $juego;
    }


        /**
         * Remove the specified resource from storage.
         */
        public function destroy(string $id)
    {
        $juego = Juegos::find($id);
        if (!$juego) {
            return response()->json(['message' => 'Game no trobat'], 404);
        }


        return Juegos::destroy($id);
    }
        public function assignarEmpresa(Request $request, $id) {
        // 1. Busquem el llibre pel seu ID a la base de dades.
        $juego = Juegos::find($id);


        // 2. Si no el trobem, retornem un error 404 immediatament per seguretat.
        if (!$juego) return response()->json(['message' => 'joc no trobat'], 404);


        // 3. Validem que la petició porti un 'autor_id' i, el més important,
        //  que aquest ID existeixi realment a la taula 'autors' (exists:autors,id).
        $request->validate(['empresa_id' => 'required|exists:empresas,id']);


        // 4. Assignem el nou ID de l'autor a la propietat 'autor_id' del model Llibre.
        $juego->empresa_id = $request->empresa_id;


        // 5. Persistim el canvi a la base de dades (executa l'UPDATE a MySQL).
        $juego->save();


        // 6. Retornem el llibre amb un mètode nou: load('autor').
        //  Això "recarrega" l'objecte incloent tota la informació de l'autor que acabem d'assignar.
        return response()->json([
            'message' => 'Empresa assignat correctament',
            'llibre' => $juego->load('autor')
        ], 200);
    }
        public function assignarPlataforma(Request $request, $id) {


        $juegos = Juegos::find($id);
        if (!$juegos) {
            return response()->json(['message' => 'Game no trobat'], 404);
        }
        // Validem que ens arribi un array d'IDs de categories que existeixin


        $request->validate([
            'plataforma' => 'required|array',
            'plataforma.*' => 'exists:plataforma,id'
        ]);


        // El mètode sync() elimina les relacions antigues i posa les noves
        $juegos->plataforma()->sync($request->plataforma);


        return response()->json([
            'message' => 'plataformas actualitzades',
            'juegos' => $juegos->load('plataforma')
        ]);
    }
    }
