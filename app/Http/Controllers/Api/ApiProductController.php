<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApiProductController extends Controller
{
    /**
     * GET /products - List products (with pagination).
     */
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(10);
        return response()->json($products);
    }

    /**
     * GET /products/{id} - Get single product.
     */
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return response()->json($product);
    }

    /**
     * POST /products - Create product.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        }

        $product = Product::create($data);

        if ($product->quantity > 0) {
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'quantity' => $product->quantity,
                'reference' => 'Initial stock on API creation',
            ]);
        }

        return response()->json([
            'message' => 'Product created successfully.',
            'product' => $product->load('category')
        ], 201);
    }

    /**
     * PUT /products/{id} - Update product.
     * Note: If uploading file in update, clients should send a POST request with _method=PUT.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);
        $data = $request->validated();
        $oldQuantity = $product->quantity;
        $newQuantity = (int)$data['quantity'];

        if ($request->hasFile('image')) {
            if ($product->image_path) {
                Storage::disk('public')->delete($product->image_path);
            }
            $path = $request->file('image')->store('products', 'public');
            $data['image_path'] = $path;
        }

        $product->update($data);

        if ($newQuantity !== $oldQuantity) {
            $difference = abs($newQuantity - $oldQuantity);
            $type = $newQuantity > $oldQuantity ? 'in' : 'out';

            StockMovement::create([
                'product_id' => $product->id,
                'type' => $type,
                'quantity' => $difference,
                'reference' => "Quantity manually updated via API (from {$oldQuantity} to {$newQuantity})",
            ]);
        }

        return response()->json([
            'message' => 'Product updated successfully.',
            'product' => $product->load('category')
        ]);
    }

    /**
     * DELETE /products/{id} - Soft delete product.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json([
            'message' => 'Product soft deleted successfully.'
        ]);
    }
}
