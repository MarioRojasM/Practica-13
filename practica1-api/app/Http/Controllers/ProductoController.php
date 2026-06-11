<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

/**
 * @OA\Info(
 * version="1.0.0",
 * title="Mi Tienda Online API",
 * description="API REST para gestión de tienda Vue + Laravel",
 * @OA\Contact(email="admin@tienda.com")
 * )
 * @OA\SecurityScheme(
 * securityScheme="bearerAuth",
 * type="http",
 * scheme="bearer",
 * bearerFormat="sanctum-token"
 * )
 */
class ProductoController extends Controller
{
    use AuthorizesRequests;
    /**
     * @OA\Get(
     * path="/api/v1/productos",
     * tags={"Productos"},
     * summary="Listar productos con filtros y paginación",
     * @OA\Parameter(name="busqueda", in="query", required=false, description="Término de búsqueda", @OA\Schema(type="string")),
     * @OA\Parameter(name="categoria_id", in="query", required=false, description="ID de la categoría", @OA\Schema(type="integer")),
     * @OA\Parameter(name="precio_min", in="query", required=false, description="Precio mínimo", @OA\Schema(type="number")),
     * @OA\Parameter(name="precio_max", in="query", required=false, description="Precio máximo", @OA\Schema(type="number")),
     * @OA\Response(response=200, description="Lista de productos paginada")
     * )
     */
    public function index(Request $request)
    {
        // 1. Cargar los productos con filtros
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda)
            ->deCategoria($request->categoria_id)
            ->rangoPrecio($request->precio_min, $request->precio_max)
            ->orderBy($request->get('orden', 'nombre'), $request->get('dir', 'asc'))
            ->paginate($request->get('por_pagina', 15));

        // 2. Retornar con metadatos
        return ProductoResource::collection($productos);
    }

    /**
     * @OA\Post(
     * path="/api/v1/productos",
     * tags={"Productos"},
     * summary="Crear un nuevo producto",
     * security={{"bearerAuth":{}}},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"nombre","precio"},
     * @OA\Property(property="nombre", type="string", example="Persona 3 Reload"),
     * @OA\Property(property="descripcion", type="string", example="JRPG con mecánicas de tiempo y vínculos sociales."),
     * @OA\Property(property="precio", type="number", example=1200.50),
     * @OA\Property(property="categoria_id", type="integer", example=1)
     * )
     * ),
     * @OA\Response(response=201, description="Producto creado"),
     * @OA\Response(response=403, description="No autorizado (Solo Admin/Editor)")
     * )
     */
    public function store(StoreProductoRequest $request)
    {
        // 1. Autorizar Admin o Editor
        $this->authorize('create', Producto::class);
        
        // 2. Crear producto
        $producto = Producto::create($request->all());
        
        // 3. Retornar respuesta
        return response()->json($producto, 201);
    }

    /**
     * @OA\Delete(
     * path="/api/v1/productos/{id}",
     * tags={"Productos"},
     * summary="Eliminar un producto",
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\Response(response=200, description="Producto eliminado"),
     * @OA\Response(response=403, description="No autorizado (Solo Admin)")
     * )
     */
    public function destroy($id)
    {
        // 1. Buscar producto
        $producto = Producto::findOrFail($id);
        
        // 2. Autorizar solo Admin
        $this->authorize('delete', $producto);
        
        // 3. Eliminar
        $producto->delete();
        
        // 4. Retornar mensaje
        return response()->json(['message' => 'Producto eliminado correctamente']);
    }

    /**
     * @OA\Put(
     * path="/api/v1/productos/{id}",
     * tags={"Productos"},
     * summary="Actualizar un producto",
     * security={{"bearerAuth":{}}},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="nombre", type="string", example="Persona 3 Reload - Edición Aigis"),
     * @OA\Property(property="precio", type="number", example=2500.00)
     * )
     * ),
     * @OA\Response(response=200, description="Producto actualizado"),
     * @OA\Response(response=403, description="No autorizado (Solo Admin/Editor)")
     * )
     */
    public function update(UpdateProductoRequest $request, $id)
    {
        // 1. Buscar producto
        $producto = Producto::findOrFail($id);
        
        // 2. Autorizar Admin o Editor
        $this->authorize('update', $producto);
        
        // 3. Actualizar datos
        $producto->update($request->all());
        
        // 4. Retornar respuesta
        return response()->json($producto);
    }

    /**
     * @OA\Get(
     * path="/api/v1/productos/{id}",
     * tags={"Productos"},
     * summary="Mostrar un producto específico",
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\Response(response=200, description="Producto encontrado"),
     * @OA\Response(response=404, description="Producto no encontrado")
     * )
     */
    public function show($id)
    {
        // 1. Buscar producto
        $producto = Producto::findOrFail($id);
        
        // 2. Retornar respuesta
        return response()->json($producto, 200);
    }
}