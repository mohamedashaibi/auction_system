<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lot;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class LotController extends Controller
{
    /**
     * Display a listing of lots.
     */
    public function index(Request $request)
    {
        $query = Lot::with(['auction', 'consignor', 'bids.bidder']);

        // Filter by auction through relationship
        if ($request->has('auction_id')) {
            $query->whereHas('auction', function ($q) use ($request) {
                $q->where('id', $request->auction_id);
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Search by title, description, or artist
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('artist', 'like', "%{$search}%");
            });
        }

        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('starting_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('starting_price', '<=', $request->max_price);
        }

        // Filter by consignor
        if ($request->has('consignor_id')) {
            $query->where('consignor_id', $request->consignor_id);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'lot_number');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $lots = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $lots
        ]);
    }

    /**
     * Store a newly created lot.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Lot::class);

        $validator = Validator::make($request->all(), [
            'lot_number' => 'required|string|max:50|unique:lots',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'estimated_low' => 'nullable|numeric|min:0',
            'estimated_high' => 'nullable|numeric|min:0|gte:estimated_low',
            'starting_price' => 'required|numeric|min:0',
            'reserve_price' => 'nullable|numeric|min:0',
            'bid_increment' => 'required|numeric|min:0.01',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'provenance' => 'nullable|array',
            'condition_report' => 'nullable|string',
            'dimensions' => 'nullable|string|max:100',
            'medium' => 'nullable|string|max:100',
            'year_created' => 'nullable|string|max:20',
            'artist' => 'nullable|string|max:255',
            'consignor_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $lot = Lot::create([
            ...$request->validated(),
            'current_bid' => $request->starting_price,
        ]);

        $lot->load(['auction', 'consignor']);

        return response()->json([
            'success' => true,
            'message' => 'Lot created successfully',
            'data' => $lot
        ], 201);
    }

    /**
     * Display the specified lot.
     */
    public function show(Lot $lot)
    {
        $lot->load(['auction', 'consignor', 'bids.bidder']);

        return response()->json([
            'success' => true,
            'data' => $lot
        ]);
    }

    /**
     * Update the specified lot.
     */
    public function update(Request $request, Lot $lot)
    {
        $this->authorize('update', $lot);

        $validator = Validator::make($request->all(), [
            'lot_number' => 'sometimes|required|string|max:50|unique:lots,lot_number,' . $lot->id,
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'estimated_low' => 'nullable|numeric|min:0',
            'estimated_high' => 'nullable|numeric|min:0|gte:estimated_low',
            'starting_price' => 'sometimes|required|numeric|min:0',
            'reserve_price' => 'nullable|numeric|min:0',
            'bid_increment' => 'sometimes|required|numeric|min:0.01',
            'status' => 'sometimes|required|in:pending,active,sold,passed,withdrawn',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'provenance' => 'nullable|array',
            'condition_report' => 'nullable|string',
            'dimensions' => 'nullable|string|max:100',
            'medium' => 'nullable|string|max:100',
            'year_created' => 'nullable|string|max:20',
            'artist' => 'nullable|string|max:255',
            'consignor_id' => 'sometimes|required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $lot->update($request->validated());
        $lot->load(['auction', 'consignor']);

        return response()->json([
            'success' => true,
            'message' => 'Lot updated successfully',
            'data' => $lot
        ]);
    }

    /**
     * Remove the specified lot.
     */
    public function destroy(Lot $lot)
    {
        $this->authorize('delete', $lot);

        $lot->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lot deleted successfully'
        ]);
    }

    /**
     * Activate a lot.
     */
    public function activate(Lot $lot)
    {
        $this->authorize('activate', $lot);

        if ($lot->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending lots can be activated'
            ], 400);
        }

        $lot->update(['status' => 'active']);

        return response()->json([
            'success' => true,
            'message' => 'Lot activated successfully',
            'data' => $lot
        ]);
    }

    /**
     * Mark lot as sold.
     */
    public function markSold(Lot $lot)
    {
        $this->authorize('markSold', $lot);

        if ($lot->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Only active lots can be marked as sold'
            ], 400);
        }

        $lot->update(['status' => 'sold']);

        return response()->json([
            'success' => true,
            'message' => 'Lot marked as sold successfully',
            'data' => $lot
        ]);
    }

    /**
     * Withdraw a lot.
     */
    public function withdraw(Lot $lot)
    {
        $this->authorize('withdraw', $lot);

        if (!in_array($lot->status, ['pending', 'active'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only pending or active lots can be withdrawn'
            ], 400);
        }

        $lot->update(['status' => 'withdrawn']);

        return response()->json([
            'success' => true,
            'message' => 'Lot withdrawn successfully',
            'data' => $lot
        ]);
    }
}
