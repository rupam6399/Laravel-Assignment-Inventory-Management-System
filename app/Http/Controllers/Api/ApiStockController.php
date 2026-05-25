<?php

namespace App\Http\Controllers; // Wait! In app/Http/Controllers/Api, it should be namespace App\Http\Controllers\Api;
// Let's make sure the namespace matches!

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Http\Requests\StockAdjustmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiStockController extends Controller
{
    /**
     * POST /stock/in – Increase stock.
     */
    public function stockIn(StockAdjustmentRequest $request)
    {
        $validated = $request->validated();
        
        $product = DB::transaction(function () use ($validated) {
            $product = Product::findOrFail($validated['product_id']);
            $product->increment('quantity', $validated['quantity']);
            
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'reference' => $validated['reference'] ?? 'API Stock In adjustment',
            ]);
            
            return $product;
        });

        return response()->json([
            'message' => 'Stock increased successfully.',
            'product' => $product
        ]);
    }

    /**
     * POST /stock/out – Decrease stock.
     */
    public function stockOut(StockAdjustmentRequest $request)
    {
        $validated = $request->validated();
        $product = Product::findOrFail($validated['product_id']);

        if ($product->quantity < $validated['quantity']) {
            return response()->json([
                'message' => "Insufficient stock. Current stock is {$product->quantity}, cannot decrease by {$validated['quantity']}."
            ], 400);
        }

        $product = DB::transaction(function () use ($product, $validated) {
            $product->decrement('quantity', $validated['quantity']);
            
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'out',
                'quantity' => $validated['quantity'],
                'reference' => $validated['reference'] ?? 'API Stock Out adjustment',
            ]);
            
            return $product;
        });

        return response()->json([
            'message' => 'Stock decreased successfully.',
            'product' => $product
        ]);
    }
}
