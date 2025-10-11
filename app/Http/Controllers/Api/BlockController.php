<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Block;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    /**
     * Display a listing of all blocks.
     */
    public function index()
    {
        $blocks = Block::with(['building', 'customer', 'payments'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $blocks,
        ]);
    }

    /**
     * Store a newly created block in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'status'        => 'required|boolean',
            'property_type' => 'required|string|max:255',
            'deal_type'     => 'required|string|max:255',
            'unique_id'     => 'required|string|max:255|unique:blocks,unique_id',
            'floor'         => 'nullable|string|max:255',
            'owner_name'    => 'nullable|string|max:255',
            'price'         => 'nullable|numeric',
            'rent'          => 'nullable|numeric',
            'rooms'         => 'nullable|integer',
            'area'          => 'nullable|numeric',
            'description'   => 'nullable|string',
            'building_id'   => 'required|exists:buildings,id',
            'customer_id'   => 'nullable|exists:customers,id',
        ]);

        $block = Block::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Block created successfully.',
            'data'    => $block->load(['building', 'customer', 'payments']),
        ], 201);
    }

    /**
     * Display the specified block.
     */
    public function show(Block $block)
    {
        $block->load(['building', 'customer', 'payments']);

        return response()->json([
            'success' => true,
            'data'    => $block,
        ]);
    }

    /**
     * Update the specified block in storage.
     */
    public function update(Request $request, Block $block)
    {
        $validated = $request->validate([
            'status'        => 'sometimes|required|boolean',
            'property_type' => 'sometimes|required|string|max:255',
            'deal_type'     => 'sometimes|required|string|max:255',
            'unique_id'     => 'sometimes|required|string|max:255|unique:blocks,unique_id,' . $block->id,
            'floor'         => 'nullable|string|max:255',
            'owner_name'    => 'nullable|string|max:255',
            'price'         => 'nullable|numeric',
            'rent'          => 'nullable|numeric',
            'rooms'         => 'nullable|integer',
            'area'          => 'nullable|numeric',
            'description'   => 'nullable|string',
            'building_id'   => 'sometimes|exists:buildings,id',
            'customer_id'   => 'nullable|exists:customers,id',
        ]);

        $block->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Block updated successfully.',
            'data'    => $block->load(['building', 'customer', 'payments']),
        ]);
    }

    /**
     * Remove the specified block from storage.
     */
    public function destroy(Block $block)
    {
        $block->delete();

        return response()->json([
            'success' => true,
            'message' => 'Block deleted successfully.',
        ]);
    }
}
