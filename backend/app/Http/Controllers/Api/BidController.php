<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\Lot;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class BidController extends Controller
{
    /**
     * Display a listing of bids.
     */
    public function index(Request $request)
    {
        $query = Bid::with(['bidder', 'lot', 'auction']);

        // Filter by lot
        if ($request->has('lot_id')) {
            $query->where('lot_id', $request->lot_id);
        }

        // Filter by auction
        if ($request->has('auction_id')) {
            $query->where('auction_id', $request->auction_id);
        }

        // Filter by bidder
        if ($request->has('bidder_id')) {
            $query->where('bidder_id', $request->bidder_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'bid_time');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $bids = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $bids
        ]);
    }

    /**
     * Store a newly created bid.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Bid::class);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:manual,auto,proxy',
            'notes' => 'nullable|string|max:500',
            'lot_id' => 'required|exists:lots,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $lot = Lot::findOrFail($request->lot_id);
        $auction = $lot->auction;

        // Check if lot has an auction and if it's active
        if (!$auction || !$auction->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Auction is not active'
            ], 400);
        }

        // Check if lot is active
        if (!$lot->isActive()) {
            return response()->json([
                'success' => false,
                'message' => 'Lot is not active'
            ], 400);
        }

        // Check if bid amount is valid
        $minimumBid = $lot->current_bid + $lot->bid_increment;
        if ($request->amount < $minimumBid) {
            return response()->json([
                'success' => false,
                'message' => "Minimum bid amount is $" . number_format($minimumBid, 2)
            ], 400);
        }

        DB::beginTransaction();

        try {
            // Update previous bids to outbid status
            Bid::where('lot_id', $lot->id)
                ->where('status', 'active')
                ->update(['status' => 'outbid']);

            // Create new bid
            $bid = Bid::create([
                'amount' => $request->amount,
                'type' => $request->type,
                'status' => 'active',
                'bid_time' => now(),
                'notes' => $request->notes,
                'bidder_id' => $request->user()->id,
                'lot_id' => $request->lot_id,
            ]);

            // Update lot current bid
            $lot->update(['current_bid' => $request->amount]);

            // Update auction current bid if this is the highest bid
            $auctionHighestBid = $auction->bids()->max('amount');
            if ($request->amount >= $auctionHighestBid) {
                $auction->update(['current_bid' => $request->amount]);
            }

            DB::commit();

            $bid->load(['bidder', 'lot', 'auction']);

            return response()->json([
                'success' => true,
                'message' => 'Bid placed successfully',
                'data' => $bid
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to place bid',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified bid.
     */
    public function show(Bid $bid)
    {
        $bid->load(['bidder', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'data' => $bid
        ]);
    }

    /**
     * Update the specified bid.
     */
    public function update(Request $request, Bid $bid)
    {
        $this->authorize('update', $bid);

        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes|required|numeric|min:0.01',
            'type' => 'sometimes|required|in:manual,auto,proxy',
            'status' => 'sometimes|required|in:active,outbid,winning,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $bid->update($request->validated());
        $bid->load(['bidder', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'message' => 'Bid updated successfully',
            'data' => $bid
        ]);
    }

    /**
     * Remove the specified bid.
     */
    public function destroy(Bid $bid)
    {
        $this->authorize('delete', $bid);

        $bid->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bid deleted successfully'
        ]);
    }

    /**
     * Cancel a bid.
     */
    public function cancel(Bid $bid)
    {
        $this->authorize('cancel', $bid);

        if ($bid->status !== 'active') {
            return response()->json([
                'success' => false,
                'message' => 'Only active bids can be cancelled'
            ], 400);
        }

        $bid->update(['status' => 'cancelled']);

        return response()->json([
            'success' => true,
            'message' => 'Bid cancelled successfully',
            'data' => $bid
        ]);
    }

    /**
     * Get bids for a specific lot.
     */
    public function getLotBids(Lot $lot)
    {
        $bids = $lot->bids()
            ->with('bidder')
            ->orderBy('amount', 'desc')
            ->orderBy('bid_time', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bids
        ]);
    }

    /**
     * Get bids for a specific auction.
     */
    public function getAuctionBids(Auction $auction)
    {
        $bids = $auction->bids()
            ->with(['bidder', 'lot'])
            ->orderBy('amount', 'desc')
            ->orderBy('bid_time', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $bids
        ]);
    }

    /**
     * Get user's bids.
     */
    public function getUserBids(Request $request)
    {
        $bids = $request->user()->bids()
            ->with(['lot', 'auction'])
            ->orderBy('bid_time', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $bids
        ]);
    }
}
