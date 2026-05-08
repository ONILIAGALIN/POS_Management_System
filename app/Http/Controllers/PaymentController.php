<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Sale;
use Validator;
class PaymentController extends Controller
{
    public function payment (Request $request){
        $validator = Validator::make($request->all(), [
            'sale_id' => 'required|exists:sales,id',
            'payment_method' => 'required|string|max:255',
            'amount_paid' => 'required|numeric|min:0',
            'transaction_reference' => 'nullable|string|max:255',
            'proof_image' => 'nullable|file|mimes:jpg,png,pdf',
            'payment_date' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }
        $validated = $validator->validated();
        if($request->hasFile('proof_image')){
            $path = $request->file('proof_image')->store('gcash_proofs', 'public');
            $validated['proof_image'] = $path;
        }
        $validated['status'] = $validated["payment_method"] === "Cash" ? "Completed" : "Pending";
        $validated['payment_date'] = $validated['payment_date'] ?? now();
        $payment = Payment::create($validated);
        if ($validated['status'] === 'Completed') {
            $sale = Sale::find($validated['sale_id']);
            $sale->update(['payment_status' => 'Completed']);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Payment recorded successfully',
            'data' => $payment
        ], 201);
    }

    public function index()
    {
        $payments = Payment::with('sale')->get();
        return response()->json([
            'ok' => true,
            'message' => 'Payments retrieved successfully',
            'data' => $payments
        ], 200);
    }

    public function show($id)
    {
        $payment = Payment::with('sale')->find($id);
        return response()->json([
            'ok' => true,
            'message' => 'Payment retrieved successfully',
            'data' => $payment
        ], 200);
    }

    public function update(Request $request, Payment $payment){
        $validator = Validator::make($request->all(), [
            'payment_method' => 'sometimes|string|max:255',
            'amount_paid' => 'sometimes|numeric|min:0',
            'proof_image' => 'nullable|string|max:255',
            'status' => 'sometimes|string|max:50',
            'payment_date' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => "Request didn't pass the validation",
                'errors' => $validator->errors()
            ], 400);
        }

        $data = $validator->validated();
        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('gcash_proofs', 'public');
            $data['proof_image'] = $path;
        }

        if (isset($data['status']) && $data['status'] === 'Completed') {
            $sale = Sale::find($payment->sale_id);
            $sale->update(['payment_status' => 'Completed']);
        }
        return response()->json([
            'ok' => true,
            'message' => 'Payment updated successfully',
            'data' => $payment
        ], 200);
    }

    public function destroy(Payment $payment){
        $payment->delete();
        return response()->json([
            'ok' => true,
            'message' => 'Payment deleted successfully'
        ], 200);
    }
}
