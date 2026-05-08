<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\Product;
use Validator;
class SaleController extends Controller
{
    public function sale (Request $request){
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $sale = Sale::create([
            'user_id' => $validated['user_id'],
            'total_amount' => $validated['total_amount'],
            'sale_date' => $validated['sale_date'],
            'payment_status' => 'pending',
        ]);

        $total = 0;
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $sub_total = $product->price * $item['quantity'];
            $total += $sub_total;

            $sale->saleItems()->create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $product->price,
                'total_price' => $sub_total,
            ]);

            $product->decrement('stock_quantity', $item['quantity']);
        }
        $sale->update(['total_amount' => $total]);
        return response()->json([
            'ok' => true,
            'message' => 'Sale created successfully',
            'sale' => $sale->load('saleItems')
        ], 201);
    }

    public function index()
    {
        $sales = Sale::with(['user', 'saleItems', 'payments'])->get();
        return response()->json([
            'ok' => true,
            'message' => 'Sales retrieved successfully',
            'data' => $sales
        ], 200);
    }

    public function show($id){
        $sale = Sale::with(['user', 'saleItems', 'payments'])->find($id);
        return response()->json([
            'ok' => true,
            'message' => 'Sale retrieved successfully',
            'data' => $sale
        ], 200);
    }

    public function update(Request $request, Sale $sale)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'sometimes|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $sale->update($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Sale updated successfully',
            'sale' => $sale
        ], 200);
    }

    public function void(Sale $sale){
        $sale->update(['payment_status' => 'voided']);
        return response()->json([
            'ok' => true,
            'message' => 'Sale voided successfully'
        ], 200);
    }
}
