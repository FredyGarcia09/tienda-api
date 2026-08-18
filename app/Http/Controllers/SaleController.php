<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /**
     * Muestra la lista de todas las ventas registradas
     * GET /api/sales
     */
    public function index(): JsonResponse
    {
        // Eager Loading
        $sales = Sale::with('product')->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'message' => 'Listado de ventas recuperado exitosamente.',
            'data' => $sales,
        ], 200);
    }

    /**
     * Registra una nueva venta y descuenta el stock
     * POST /api/sales
     */
    public function store(Request $request): JsonResponse
    {
        // Validación de las entradas HTTP
        $validated = $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        try {
            // Transacción de BD
            $sale = DB::transaction(function () use ($validated) {
                // Bloqueo y recuperación del producto
                $product = Product::findOrFail($validated['product_id']);

                // Validar si el producto está activo
                if (!$product->is_active) {
                    throw ValidationException::withMessages([
                        'product_id' => ['El producto seleccionado se encuentra inactivo para la venta.'],
                    ]);
                }

                // Validar disponibilidad
                if ($product->stock < $validated['quantity']) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Stock insuficiente. Stock actual disponible: {$product->stock} unidades."],
                    ]);
                }

                // Descontar inventario
                $product->decrement('stock', $validated['quantity']);

                // Calcular importes
                $unitPrice = $product->price;
                $totalAmount = $unitPrice * $validated['quantity'];

                // Persistir venta
                return Sale::create([
                    'product_id' => $product->id,
                    'quantity' => $validated['quantity'],
                    'unit_price' => $unitPrice,
                    'total_amount' => $totalAmount,
                ]);
            });

            // Retornar la venta con los datos del producto
            return response()->json([
                'success' => true,
                'message' => 'Venta registrada con éxito y stock actualizado.',
                'data' => $sale->load('product'),
            ], 201); // 201 Created

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación en la transacción.',
                'errors' => $e->errors(),
            ], 422); // 422 Unprocessable Entity
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error interno al procesar la venta.',
                'error' => $e->getMessage(),
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Consulta el detalle de una venta en específico por su ID
     * GET /api/sales/{id}
     */
    public function show(int $id): JsonResponse
    {
        $sale = Sale::with('product')->find($id);

        if (!$sale) {
            return response()->json([
                'success' => false,
                'message' => "La venta con ID {$id} no fue encontrada en el sistema.",
            ], 404); // 404 Not Found
        }

        return response()->json([
            'success' => true,
            'message' => 'Detalle de la venta recuperado exitosamente.',
            'data' => $sale,
        ], 200); // 200 OK
    }
}