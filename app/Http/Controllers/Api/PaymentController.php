<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of all payments.
     */
    public function index()
    {
        $payments = Payment::with(['block', 'user', 'customer'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $payments,
        ]);
    }

    /**
     * Store a newly created payment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'date'        => 'required|date',
            'status'      => 'required|string|in:paid,unpaid',
            'type'        => 'required|string|in:cash,bank,cheque,other',
            'document'    => 'nullable|array',
            'amount'      => 'required|numeric|min:0',
            'block_id'    => 'required|exists:blocks,id',
            'user_id'     => 'required|exists:users,id',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $payment = Payment::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment created successfully.',
            'data'    => $payment->load(['block', 'user', 'customer']),
        ], 201);
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        $payment->load(['block', 'user', 'customer']);

        return response()->json([
            'success' => true,
            'data'    => $payment,
        ]);
    }

    /**
     * Update the specified payment in storage.
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'date'        => 'sometimes|required|date',
            'status'      => 'sometimes|required|string|in:paid,unpaid',
            'type'        => 'sometimes|required|string|in:cash,bank,cheque,other',
            'document'    => 'nullable|array',
            'amount'      => 'sometimes|required|numeric|min:0',
            'block_id'    => 'sometimes|exists:blocks,id',
            'user_id'     => 'sometimes|exists:users,id',
            'customer_id' => 'sometimes|exists:customers,id',
        ]);

        $payment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully.',
            'data'    => $payment->load(['block', 'user', 'customer']),
        ]);
    }

    /**
     * Remove the specified payment from storage.
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully.',
        ]);
    }
}
