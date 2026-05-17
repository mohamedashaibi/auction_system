<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class AuctionController extends Controller
{
    /**
     * Display a listing of auctions.
     */
    public function index(Request $request)
    {
        $query = Auction::with(['creator', 'lot', 'bids']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Search by title, description, or lot details
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('lot', function ($lotQuery) use ($search) {
                      $lotQuery->where('title', 'like', "%{$search}%")
                               ->orWhere('artist', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by date range
        if ($request->has('start_date')) {
            $query->where('start_time', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->where('end_time', '<=', $request->end_date);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $auctions = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $auctions
        ]);
    }

    /**
     * Store a newly created auction.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Auction::class);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0',
            'reserve_price' => 'nullable|numeric|min:0',
            'bid_increment' => 'required|numeric|min:0.01',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'type' => 'required|in:live,online,sealed_bid',
            'location' => 'nullable|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'category' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
            'lot_id' => 'required|exists:lots,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $auction = Auction::create([
            ...$request->validated(),
            'created_by' => $request->user()->id,
            'current_bid' => $request->starting_price,
        ]);

        $auction->load(['creator', 'lot']);

        return response()->json([
            'success' => true,
            'message' => 'Auction created successfully',
            'data' => $auction
        ], 201);
    }

    /**
     * Display the specified auction.
     */
    public function show(Auction $auction)
    {
        $auction->load(['creator', 'lot.bids.bidder', 'bids.bidder']);

        return response()->json([
            'success' => true,
            'data' => $auction
        ]);
    }

    /**
     * Update the specified auction.
     */
    public function update(Request $request, Auction $auction)
    {
        $this->authorize('update', $auction);

        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'starting_price' => 'sometimes|required|numeric|min:0',
            'reserve_price' => 'nullable|numeric|min:0',
            'bid_increment' => 'sometimes|required|numeric|min:0.01',
            'start_time' => 'sometimes|required|date|after:now',
            'end_time' => 'sometimes|required|date|after:start_time',
            'status' => 'sometimes|required|in:draft,active,paused,completed,cancelled',
            'type' => 'sometimes|required|in:live,online,sealed_bid',
            'location' => 'nullable|string|max:255',
            'images' => 'nullable|array',
            'images.*' => 'string',
            'category' => 'nullable|string|max:255',
            'terms_conditions' => 'nullable|string',
            'lot_id' => 'sometimes|required|exists:lots,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $auction->update($request->validated());
        $auction->load(['creator', 'lot']);

        return response()->json([
            'success' => true,
            'message' => 'Auction updated successfully',
            'data' => $auction
        ]);
    }

    /**
     * Remove the specified auction.
     */
    public function destroy(Auction $auction)
    {
        $this->authorize('delete', $auction);

        $auction->delete();

        return response()->json([
            'success' => true,
            'message' => 'Auction deleted successfully'
        ]);
    }

    /**
     * Start an auction.
     */
    public function start(Auction $auction)
    {
        $this->authorize('start', $auction);

        if ($auction->status !== 'draft') {
            return response()->json([
                'success' => false,
                'message' => 'Auction can only be started from draft status'
            ], 400);
        }

        $auction->update([
            'status' => 'active',
            'start_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Auction started successfully',
            'data' => $auction
        ]);
    }

    /**
     * Pause an auction.
     */
    public function pause(Auction $auction)
    {
        $this->authorize('pause', $auction);

        if ($auction->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Only active auctions can be paused'
            ], 400);
        }

        $auction->update(['status' => 'paused']);

        return response()->json([
            'success' => true,
            'message' => 'Auction paused successfully',
            'data' => $auction
        ]);
    }

    /**
     * Complete an auction.
     */
    public function complete(Auction $auction)
    {
        $this->authorize('complete', $auction);

        if (!in_array($auction->status, ['active', 'paused'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only active or paused auctions can be completed'
            ], 400);
        }

        $auction->update([
            'status' => 'completed',
            'end_time' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Auction completed successfully',
            'data' => $auction
        ]);
    }
}
