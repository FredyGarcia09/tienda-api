<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Ver todos los productos activos. (GET api/products)
     */
    public function index()
    {
        $products = Product::where('is_active', true)->get();
        return response()->json($products);
    }

    /**
     * Ver todos los productos (activos e inactivos). (GET api/products/all)
     */
    public function all()
    {
        $products = Product::all();
        return response()->json($products);
    }

    /**
     * Crear un producto nuevo. (POST api/products)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $product = Product::create($request->all());
        
        return response()->json([
            'message' => 'PRoducto creado exitosamente.',
            'product' => $product
        ], 201);
    }

    /**
     * Ver un producto específico. (GET api/products/{id})
     */
    public function show($id)
    {
        $product = Product::where('id', $id)->where('is_active', true)->firstOrFail();
        return response()->json($product);
    }

    /**
     * Modificar un producto específico. (PUT/PATCH api/products/{id})
     */
    public function update(Request $request, $id)
    {
        $product = Product::where('id', $id)->where('is_active', true)->firstOrFail();
        
        $product->update($request->all());
        return response()->json([
            'message' => 'PRoducto actualizado con éxito.',
            'product' => $product
        ]);
    }

    /**
     * ELiminación lógica de un producto específico. (DELETE api/products/{id})
     */
    public function destroy($id)
    {
        $product = Product::where('id', $id)->where('is_active', true)->firstOrFail();
        $product->update(['is_active' => false]);
        return response()->json([
            'message' => 'Producto eliminado con éxito.'
        ]);
    }

    /**
     * Dar de alta / reactivar un producto inactivo. (PATCH api/products/{id}/activate)
     */
    public function activate($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => true]);

        return response()->json([
            'message' => 'Producto dado de alta con éxito.',
            'product' => $product
        ]);
    }
}
