<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    /**
     * Display a listing of all expenses.
     */
    public function index()
    {
        $expenses = Expense::with(['user', 'building'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $expenses,
        ]);
    }

    /**
     * Store a newly created expense in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount'      => 'required|numeric|min:0',
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|string|in:paid,unpaid',
            'type'        => 'required|string|in:cash,bank,cheque,other',
            'document'    => 'nullable|array',
            'user_id'     => 'required|exists:users,id',
            'building_id' => 'required|exists:buildings,id',
        ]);

        $expense = Expense::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense created successfully.',
            'data'    => $expense->load(['user', 'building']),
        ], 201);
    }

    /**
     * Display the specified expense.
     */
    public function show(Expense $expense)
    {
        $expense->load(['user', 'building']);

        return response()->json([
            'success' => true,
            'data'    => $expense,
        ]);
    }

    /**
     * Update the specified expense in storage.
     */
    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'amount'      => 'sometimes|required|numeric|min:0',
            'title'       => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'sometimes|required|string|in:paid,unpaid',
            'type'        => 'sometimes|required|string|in:cash,bank,cheque,other',
            'document'    => 'nullable|array',
            'user_id'     => 'sometimes|exists:users,id',
            'building_id' => 'sometimes|exists:buildings,id',
        ]);

        $expense->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Expense updated successfully.',
            'data'    => $expense->load(['user', 'building']),
        ]);
    }

    /**
     * Remove the specified expense from storage.
     */
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted successfully.',
        ]);
    }
}
