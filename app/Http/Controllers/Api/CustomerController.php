<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index()
    {
        $customers = Customer::with(['blocks', 'payments'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $customers,
        ]);
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:customers,email',
            'password'         => 'required|string|min:6',
            'nid'              => 'nullable|string|max:255',
            'phone'            => 'required|string|max:20',
            'secondary_phone'  => 'nullable|string|max:20',
            'profile'          => 'nullable|string',
            'nid_file'         => 'nullable|string',
            'document'         => 'nullable|array',
        ]);

        // Hash password before storing
        $validated['password'] = Hash::make($validated['password']);

        $customer = Customer::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully.',
            'data'    => $customer->load(['blocks', 'payments']),
        ], 201);
    }

    /**
     * Display the specified customer.
     */
    public function show(Customer $customer)
    {
        $customer->load(['blocks', 'payments']);

        return response()->json([
            'success' => true,
            'data'    => $customer,
        ]);
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name'             => 'sometimes|required|string|max:255',
            'email'            => 'sometimes|required|email|unique:customers,email,' . $customer->id,
            'password'         => 'nullable|string|min:6',
            'nid'              => 'nullable|string|max:255',
            'phone'            => 'sometimes|required|string|max:20',
            'secondary_phone'  => 'nullable|string|max:20',
            'profile'          => 'nullable|string',
            'nid_file'         => 'nullable|string',
            'document'         => 'nullable|array',
        ]);

        // Hash password only if provided
        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $customer->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully.',
            'data'    => $customer->load(['blocks', 'payments']),
        ]);
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy(Customer $customer)
    {
        $customer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully.',
        ]);
    }
}
