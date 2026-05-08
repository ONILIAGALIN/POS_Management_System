<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Validator;
class ProductController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }
        $validated = $validator->validated();
        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'price' => $validated['price'],
            'stock_quantity' => $validated['stock_quantity'],
            'status' => $validated['status'],
        ]);
        return response()->json([
            'ok' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    public function index(){
        $product = Product::with('category')->where('status',"Active")->get();
        return response()->json([
            'ok' => true,
            'message' => 'Products retrieved successfully',
            'data' => $product
        ], 200);
    }

    public function show($id)
    {
        $product = Product::with('category')->find($id);
        if (!$product) {
            return response()->json([
                'ok' => false,
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Product retrieved successfully',
            'data' => $product
        ], 200);
    }

    public function update(Request $request, Product $product)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'sometimes|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock_quantity' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $product->update($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);
    }

    public function archive(Product $product){
        $product->update(['status' => 'inactive']);
        return response()->json([
            "ok" => true,
            "message" => "Product archived successfully"
        ],200);
    }
}
