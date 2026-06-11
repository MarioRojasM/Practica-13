<?php

namespace App\Http\Controllers\Api\V2;

// 1. Importamos tu controlador V1 y le ponemos un alias para no confundirnos
use App\Http\Controllers\ProductoController as V1ProductoController; // [cite: 44-45]
use Illuminate\Http\Request;
use App\Models\Producto;
use App\Http\Resources\ProductoResource;

// 2. Heredamos del V1 en lugar del Controller base
class ProductoController extends V1ProductoController // [cite: 45]
{
    /**
     * @OA\Get(
     * path="/api/v2/productos",
     * tags={"Productos V2"},
     * summary="Listar productos con búsqueda Full-Text",
     * @OA\Parameter(
     * name="q",
     * in="query",
     * description="Término de búsqueda Full-Text (ej. Persona 3)",
     * required=false,
     * @OA\Schema(type="string")
     * ),
     * @OA\Response(response=200, description="Lista de productos filtrada")
     * )
     */
    public function index(Request $request) // [cite: 46]
    {
        // v2: agrega búsqueda full-text con MySQL FULLTEXT [cite: 47]
        $query = Producto::with('categoria'); // [cite: 48]
        
        if ($request->q) { // [cite: 49]
            $query->whereFullText(['nombre','descripcion'], $request->q); // [cite: 50]
        } // [cite: 51]
        
        return ProductoResource::collection( // [cite: 52]
            $query->paginate(15) // [cite: 53]
        ); // [cite: 54]
    }
}