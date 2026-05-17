<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Lot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class FinancialController extends Controller
{
    /**
     * Display financial dashboard.
     */
    public function dashboard(Request $request)
    {
        $this->authorize('view-financial-reports', Payment::class);

        $totalPayments = Payment::sum('total_amount');
        $completedPayments = Payment::where('status', 'completed')->sum('total_amount');
        $pendingPayments = Payment::where('status', 'pending')->sum('total_amount');
        $refundedPayments = Payment::where('status', 'refunded')->sum('total_amount');

        $monthlyPayments = Payment::where('status', 'completed')
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        $topBidders = User::whereHas('payments', function ($query) {
            $query->where('status', 'completed');
        })
        ->withSum('payments', 'total_amount')
        ->orderBy('payments_sum_total_amount', 'desc')
        ->limit(10)
        ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_payments' => $totalPayments,
                'completed_payments' => $completedPayments,
                'pending_payments' => $pendingPayments,
                'refunded_payments' => $refundedPayments,
                'monthly_payments' => $monthlyPayments,
                'top_bidders' => $topBidders,
            ]
        ]);
    }

    /**
     * Create an invoice.
     */
    public function createInvoice(Request $request)
    {
        $this->authorize('create-invoices', Payment::class);

        $validator = Validator::make($request->all(), [
            'lot_id' => 'required|exists:lots,id',
            'payer_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'commission' => 'nullable|numeric|min:0',
            'buyer_premium' => 'nullable|numeric|min:0',
            'payment_method' => 'required|in:credit_card,bank_transfer,check,cash,wire_transfer',
            'due_date' => 'required|date|after:today',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $lot = Lot::findOrFail($request->lot_id);
        $commission = $request->commission ?? 0;
        $buyerPremium = $request->buyer_premium ?? 0;
        $totalAmount = $request->amount + $commission + $buyerPremium;

        $payment = Payment::create([
            'transaction_id' => 'INV-' . Str::upper(Str::random(10)),
            'amount' => $request->amount,
            'commission' => $commission,
            'buyer_premium' => $buyerPremium,
            'total_amount' => $totalAmount,
            'status' => 'pending',
            'payment_method' => $request->payment_method,
            'payment_details' => [
                'due_date' => $request->due_date,
                'invoice_notes' => $request->notes,
            ],
            'notes' => $request->notes,
            'payer_id' => $request->payer_id,
            'lot_id' => $request->lot_id,
        ]);

        $payment->load(['payer', 'lot', 'auction']);

        return response()->json([
            'success' => true,
            'message' => 'Invoice created successfully',
            'data' => $payment
        ], 201);
    }

    /**
     * Process a deposit.
     */
    public function processDeposit(Request $request)
    {
        $this->authorize('manage-deposits', Payment::class);

        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:credit_card,bank_transfer,check,cash,wire_transfer',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::findOrFail($request->user_id);

        $payment = Payment::create([
            'transaction_id' => 'DEP-' . Str::upper(Str::random(10)),
            'amount' => $request->amount,
            'commission' => 0,
            'buyer_premium' => 0,
            'total_amount' => $request->amount,
            'status' => 'completed',
            'payment_method' => $request->payment_method,
            'payment_details' => [
                'type' => 'deposit',
                'notes' => $request->notes,
            ],
            'notes' => $request->notes,
            'payer_id' => $user->id,
            'lot_id' => null, // Deposit doesn't belong to a specific lot
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Deposit processed successfully',
            'data' => $payment
        ], 201);
    }

    /**
     * Process a refund.
     */
    public function processRefund(Request $request, Payment $payment)
    {
        $this->authorize('process-refunds', Payment::class);

        $validator = Validator::make($request->all(), [
            'refund_amount' => 'required|numeric|min:0.01|max:' . $payment->total_amount,
            'refund_reason' => 'required|string|max:500',
            'refund_method' => 'required|in:original_payment,check,wire_transfer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        if ($payment->status !== 'completed') {
            return response()->json([
                'success' => false,
                'message' => 'Only completed payments can be refunded'
            ], 400);
        }

        $payment->update([
            'status' => 'refunded',
            'payment_details' => array_merge($payment->payment_details ?? [], [
                'refund_amount' => $request->refund_amount,
                'refund_reason' => $request->refund_reason,
                'refund_method' => $request->refund_method,
                'refunded_at' => now(),
                'refunded_by' => $request->user()->id,
            ])
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Refund processed successfully',
            'data' => $payment
        ]);
    }

    /**
     * Get financial reports.
     */
    public function getReports(Request $request)
    {
        $this->authorize('view-financial-reports', Payment::class);

        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());

        $payments = Payment::whereBetween('created_at', [$startDate, $endDate])
            ->with(['payer', 'lot'])
            ->get();

        $totalRevenue = $payments->where('status', 'completed')->sum('total_amount');
        $totalCommission = $payments->where('status', 'completed')->sum('commission');
        $totalBuyerPremium = $payments->where('status', 'completed')->sum('buyer_premium');

        $paymentMethods = $payments->groupBy('payment_method')
            ->map(function ($group) {
                return [
                    'count' => $group->count(),
                    'total_amount' => $group->sum('total_amount'),
                ];
            });

        $dailyRevenue = $payments->where('status', 'completed')
            ->groupBy(function ($payment) {
                return $payment->created_at->format('Y-m-d');
            })
            ->map(function ($group) {
                return $group->sum('total_amount');
            });

        return response()->json([
            'success' => true,
            'data' => [
                'period' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ],
                'summary' => [
                    'total_revenue' => $totalRevenue,
                    'total_commission' => $totalCommission,
                    'total_buyer_premium' => $totalBuyerPremium,
                    'net_revenue' => $totalRevenue - $totalCommission,
                ],
                'payment_methods' => $paymentMethods,
                'daily_revenue' => $dailyRevenue,
                'payments' => $payments,
            ]
        ]);
    }

    /**
     * Get user's payment history.
     */
    public function getUserPayments(Request $request, User $user)
    {
        $this->authorize('view-payments', Payment::class);

        $payments = $user->payments()
            ->with(['lot', 'auction'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $payments
        ]);
    }
}
