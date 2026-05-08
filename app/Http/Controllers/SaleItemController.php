<?php

namespace App\Http\Controllers;
use App\Models\SaleItem;
use Validator;
use Illuminate\Http\Request;

class SaleItemController extends Controller
{
    public function store (Request $request)
    {
        $validator = Validator::make($request->all(), [
            'sale_id' => 'required|exists:sales,id',
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'subtotal' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }
        $validaterd = $validator->validated();
        $saleItem = SaleItem::create([
            'sale_id' => $validaterd['sale_id'],
            'product_id' => $validaterd['product_id'],
            'quantity' => $validaterd['quantity'],
            'unit_price' => $validaterd['unit_price'],
            'subtotal' => $validaterd['subtotal'],
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Sale item created successfully',
            'data' => $saleItem
        ], 201);
    }

    public function index()
    {
        $saleItems = SaleItem::with(['sale', 'product'])->get();
        return response()->json([
            'ok' => true,
            'message' => 'Sale items retrieved successfully',
            'data' => $saleItems
        ], 200);
    }

    public function show($id)
    {
        $saleItem = SaleItem::with(['sale', 'product'])->find($id);
        if (!$saleItem) {
            return response()->json([
                'ok' => false,
                'message' => 'Sale item not found'
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Sale item retrieved successfully',
            'data' => $saleItem
        ], 200);
    }

    public function update(Request $request, SaleItem $saleItem)
    {
        $validator = Validator::make($request->all(), [
            'sale_id' => 'sometimes|exists:sales,id',
            'product_id' => 'sometimes|exists:products,id',
            'quantity' => 'sometimes|integer|min:1',
            'unit_price' => 'sometimes|numeric|min:0',
            'subtotal' => 'sometimes|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $validated = $validator->validated();
        $saleItem->update($validated);

        return response()->json([
            'ok' => true,
            'message' => 'Sale item updated successfully',
            'data' => $saleItem
        ], 200);
    }

    public function destroy(SaleItem $saleItem)
    {
        $saleItem->delete();
        return response()->json([
            'ok' => true,
            'message' => 'Sale item deleted successfully'
        ], 200);
    }
}
