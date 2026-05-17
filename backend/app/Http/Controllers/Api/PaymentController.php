<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Lot;
use App\Models\Auction;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments.
     */
    public function index(Request $request)
    {
        $query = Payment::with(['payer', 'lot', 'auction']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment method
        if ($request->has('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter by lot
        if ($request->has('lot_id')) {
            $query->where('lot_id', $request->lot_id);
        }

        // Filter by auction
        if ($request->has('auction_id')) {
            $query->where('auction_id', $request->auction_id);
        }

        // Filter by payer
        if ($request->has('payer_id')) {
            $query->where('payer_id', $request->payer_id);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $payments = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Payment::class);

        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0.01',
            'commission' => 'nullable|numeric|min:0',
            'buyer_premium' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:credit_card,bank_transfer,check,cash,wire_transfer',
            'payment_details' => 'nullable|array',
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

        // Calculate total amount
        $commission = $request->commission ?? 0;
        $buyerPremium = $request->buyer_premium ?? 0;
        $totalAmount = $request->amount + $commission + $buyerPremium;

        $payment = Payment::create([
            'transaction_id' => 'TXN-' . Str::upper(Str::random(10)),
            'amount' => $request->amount,
            'commission' => $commission,
            'buyer_premium' => $buyerPremium,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_details' => $request->payment_details,
            'notes' => $request->notes,
            'payer_id' => $request->user()->id,
            'lot_id' => $request->lot_id,
        ]);

        $payment->load(['payer', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'message' => 'Payment created successfully',
            'data' => $payment
        ], 201);
    }

    /**
     * Display the specified payment.
     */
    public function show(Payment $payment)
    {
        $payment->load(['payer', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'data' => $payment
        ]);
    }

    /**
     * Update the specified payment.
     */
    public function update(Request $request, Payment $payment)
    {
        $this->authorize('update', $payment);

        $validator = Validator::make($request->all(), [
            'amount' => 'sometimes|required|numeric|min:0.01',
            'commission' => 'nullable|numeric|min:0',
            'buyer_premium' => 'nullable|numeric|min:0',
            'status' => 'sometimes|required|in:pending,processing,completed,failed,refunded',
            'payment_method' => 'sometimes|required|in:credit_card,bank_transfer,check,cash,wire_transfer',
            'payment_details' => 'nullable|array',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->validated();

        // Recalculate total amount if amount, commission, or buyer_premium changed
        if (isset($data['amount']) || isset($data['commission']) || isset($data['buyer_premium'])) {
            $amount = $data['amount'] ?? $payment->amount;
            $commission = $data['commission'] ?? $payment->commission;
            $buyerPremium = $data['buyer_premium'] ?? $payment->buyer_premium;
            $data['total_amount'] = $amount + $commission + $buyerPremium;
        }

        $payment->update($data);
        $payment->load(['payer', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully',
            'data' => $payment
        ]);
    }

    /**
     * Remove the specified payment.
     */
    public function destroy(Payment $payment)
    {
        $this->authorize('delete', $payment);

        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully'
        ]);
    }

    /**
     * Process a payment.
     */
    public function process(Payment $payment)
    {
        $this->authorize('process', $payment);

        if ($payment->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Only pending payments can be processed'
            ], 400);
        }

        $payment->update(['status' => 'processing']);

        return response()->json([
            'success' => true,
            'message' => 'Payment processing started',
            'data' => $payment
        ]);
    }

    /**
     * Complete a payment.
     */
    public function complete(Payment $payment)
    {
        $this->authorize('complete', $payment);

        if (!in_array($payment->status, ['pending', 'processing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only pending or processing payments can be completed'
            ], 400);
        }

        $payment->update(['status' => 'completed']);

        return response()->json([
            'success' => true,
            'message' => 'Payment completed successfully',
            'data' => $payment
        ]);
    }

    /**
     * Mark payment as failed.
     */
    public function fail(Payment $payment)
    {
        $this->authorize('fail', $payment);

        if (!in_array($payment->status, ['pending', 'processing'])) {
            return response()->json([
                'success' => false,
                'message' => 'Only pending or processing payments can be marked as failed'
            ], 400);
        }

        $payment->update(['status' => 'failed']);

        return response()->json([
            'success' => true,
            'message' => 'Payment marked as failed',
            'data' => $payment
        ]);
    }

    /**
     * Refund a payment.
     */
    public function refund(Payment $payment)
    {
        $this->authorize('refund', $payment);

        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Only completed payments can be refunded'
            ], 400);
        }

        $payment->update(['status' => 'refunded']);

        return response()->json([
            'success' => true,
            'message' => 'Payment refunded successfully',
            'data' => $payment
        ]);
    }

    /**
     * Get payments for a specific lot.
     */
    public function getLotPayments(Lot $lot)
    {
        $payments = $lot->payments()
            ->with(['payer', 'auction'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get payments for a specific auction.
     */
    public function getAuctionPayments(Auction $auction)
    {
        $payments = $auction->payments()
            ->with(['payer', 'lot'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }

    /**
     * Get user's payments.
     */
    public function getUserPayments(Request $request)
    {
        $payments = $request->user()->payments()
            ->with(['lot', 'auction'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
}
