<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Http\Requests\StockAdjustmentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    /**
     * Display stock movement history and adjustment forms.
     */
    public function index()
    {
        $products = Product::orderBy('name', 'asc')->get();
        
        $movements = StockMovement::with('product')
            ->latest()
            ->paginate(15);

        return view('stock.index', compact('products', 'movements'));
    }

    /**
     * Increase product stock (Stock In).
     */
    public function stockIn(StockAdjustmentRequest $request)
    {
        $validated = $request->validated();
        
        DB::transaction(function () use ($validated) {
            $product = Product::findOrFail($validated['product_id']);
            
            // Increment product quantity
            $product->increment('quantity', $validated['quantity']);
            
            // Create movement log
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $validated['quantity'],
                'reference' => $validated['reference'] ?? 'Stock In adjustment',
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', 'Stock increased successfully.');
    }

    /**
     * Decrease product stock (Stock Out).
     */
    public function stockOut(StockAdjustmentRequest $request)
    {
        $validated = $request->validated();
        $product = Product::findOrFail($validated['product_id']);

        // Prevent stock from going below zero
        if ($product->quantity < $validated['quantity']) {
            return redirect()->route('stock.index')
                ->with('error', "Insufficient stock for {$product->name}. Current stock is {$product->quantity}, cannot decrease by {$validated['quantity']}.")
                ->withInput();
        }

        DB::transaction(function () use ($product, $validated) {
            // Decrement product quantity
            $product->decrement('quantity', $validated['quantity']);
            
            // Create movement log
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'out',
                'quantity' => $validated['quantity'],
                'reference' => $validated['reference'] ?? 'Stock Out adjustment',
            ]);
        });

        return redirect()->route('stock.index')
            ->with('success', 'Stock decreased successfully.');
    }
}
