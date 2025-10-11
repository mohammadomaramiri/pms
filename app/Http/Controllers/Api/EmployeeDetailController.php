<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmployeeDetail;
use Illuminate\Http\Request;

class EmployeeDetailController extends Controller
{
    /**
     * Store a newly created employee detail in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'salary'           => 'required|numeric',
            'nid'              => 'required|string|max:255',
            'phone'            => 'required|string|max:20',
            'secondary_phone'  => 'nullable|string|max:20',
            'profile'          => 'nullable|string',
            'nid_file'         => 'nullable|string',
            'document'         => 'nullable|array',
            'user_id'          => 'required|exists:users,id',
        ]);

        // Prevent duplicate record for same user
        if (EmployeeDetail::where('user_id', $validated['user_id'])->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Employee detail already exists for this user.',
            ], 409);
        }

        $employeeDetail = EmployeeDetail::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employee detail created successfully.',
            'data'    => $employeeDetail->load('user'),
        ], 201);
    }

    /**
     * Display the specified employee detail.
     */
    public function show(EmployeeDetail $employeeDetail)
    {
        $employeeDetail->load('user');

        return response()->json([
            'success' => true,
            'data'    => $employeeDetail,
        ]);
    }

    /**
     * Update the specified employee detail in storage.
     */
    public function update(Request $request, EmployeeDetail $employeeDetail)
    {
        $validated = $request->validate([
            'salary'           => 'sometimes|required|numeric',
            'nid'              => 'sometimes|required|string|max:255',
            'phone'            => 'sometimes|required|string|max:20',
            'secondary_phone'  => 'nullable|string|max:20',
            'profile'          => 'nullable|string',
            'nid_file'         => 'nullable|string',
            'document'         => 'nullable|array',
            'user_id'          => 'sometimes|exists:users,id',
        ]);

        $employeeDetail->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employee detail updated successfully.',
            'data'    => $employeeDetail->load('user'),
        ]);
    }

    /**
     * Remove the specified employee detail from storage.
     */
    public function destroy(EmployeeDetail $employeeDetail)
    {
        $employeeDetail->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee detail deleted successfully.',
        ]);
    }
}
