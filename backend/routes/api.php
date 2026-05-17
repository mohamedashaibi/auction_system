<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuctionController;
use App\Http\Controllers\Api\LotController;
use App\Http\Controllers\Api\BidController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\FinancialController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// CORS test route
Route::get('cors-test', function () {
    return response()->json([
        'success' => true,
        'message' => 'CORS is working!',
        'timestamp' => now(),
        'origin' => request()->header('Origin'),
    ]);
});

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Public auction and lot viewing routes
Route::get('auctions', [AuctionController::class, 'index']);
Route::get('auctions/{auction}', [AuctionController::class, 'show']);
Route::get('lots', [LotController::class, 'index']);
Route::get('lots/{lot}', [LotController::class, 'show']);
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/parents', [CategoryController::class, 'parents']);
Route::get('categories/tree', [CategoryController::class, 'tree']);
Route::get('categories/{category}', [CategoryController::class, 'show']);
Route::get('categories/{category}/children', [CategoryController::class, 'children']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Auction management routes
    Route::middleware('role:admin|auctioneer')->group(function () {
        Route::post('auctions', [AuctionController::class, 'store']);
        Route::put('auctions/{auction}', [AuctionController::class, 'update']);
        Route::delete('auctions/{auction}', [AuctionController::class, 'destroy']);
        Route::post('auctions/{auction}/start', [AuctionController::class, 'start']);
        Route::post('auctions/{auction}/pause', [AuctionController::class, 'pause']);
        Route::post('auctions/{auction}/complete', [AuctionController::class, 'complete']);
    });

    // Lot management routes
    Route::middleware('role:admin|auctioneer|consignor')->group(function () {
        Route::post('lots', [LotController::class, 'store']);
        Route::put('lots/{lot}', [LotController::class, 'update']);
        Route::delete('lots/{lot}', [LotController::class, 'destroy']);
        Route::post('lots/{lot}/activate', [LotController::class, 'activate']);
        Route::post('lots/{lot}/mark-sold', [LotController::class, 'markSold']);
        Route::post('lots/{lot}/withdraw', [LotController::class, 'withdraw']);
    });

    // Bidding routes
    Route::middleware('role:bidder|admin|auctioneer')->group(function () {
        Route::get('bids', [BidController::class, 'index']);
        Route::post('bids', [BidController::class, 'store']);
        Route::get('bids/{bid}', [BidController::class, 'show']);
        Route::put('bids/{bid}', [BidController::class, 'update']);
        Route::delete('bids/{bid}', [BidController::class, 'destroy']);
        Route::post('bids/{bid}/cancel', [BidController::class, 'cancel']);
        Route::get('bids/lot/{lot}', [BidController::class, 'getLotBids']);
        Route::get('bids/auction/{auction}', [BidController::class, 'getAuctionBids']);
        Route::get('my-bids', [BidController::class, 'getUserBids']);
    });

    // Payment routes
    Route::middleware('role:bidder|admin|auctioneer')->group(function () {
        Route::get('payments', [PaymentController::class, 'index']);
        Route::post('payments', [PaymentController::class, 'store']);
        Route::get('payments/{payment}', [PaymentController::class, 'show']);
        Route::put('payments/{payment}', [PaymentController::class, 'update']);
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy']);
        Route::post('payments/{payment}/process', [PaymentController::class, 'process']);
        Route::post('payments/{payment}/complete', [PaymentController::class, 'complete']);
        Route::post('payments/{payment}/fail', [PaymentController::class, 'fail']);
        Route::post('payments/{payment}/refund', [PaymentController::class, 'refund']);
        Route::get('payments/lot/{lot}', [PaymentController::class, 'getLotPayments']);
        Route::get('payments/auction/{auction}', [PaymentController::class, 'getAuctionPayments']);
        Route::get('my-payments', [PaymentController::class, 'getUserPayments']);
    });

    // Category management routes
    Route::middleware('role:admin|auctioneer')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);
        Route::post('categories/{category}/toggle-active', [CategoryController::class, 'toggleActive']);
    });

    // Registration Department routes
    Route::middleware('role:registration_manager|registration_staff|admin')->group(function () {
        Route::get('registration/users', [RegistrationController::class, 'index']);
        Route::post('registration/buyers', [RegistrationController::class, 'registerBuyer']);
        Route::post('registration/sellers', [RegistrationController::class, 'registerSeller']);
        Route::post('registration/{user}/approve', [RegistrationController::class, 'approveRegistration']);
        Route::post('registration/{user}/reject', [RegistrationController::class, 'rejectRegistration']);
        Route::post('registration/{user}/bidding-number', [RegistrationController::class, 'assignBiddingNumber']);
        Route::post('registration/lots/{lot}/evaluate', [RegistrationController::class, 'evaluateLot']);
        Route::post('registration/lots/{lot}/validate', [RegistrationController::class, 'validateLot']);
    });

    // Financial Department routes
    Route::middleware('role:financial_manager|financial_staff|admin')->group(function () {
        Route::get('financial/dashboard', [FinancialController::class, 'dashboard']);
        Route::post('financial/invoices', [FinancialController::class, 'createInvoice']);
        Route::post('financial/deposits', [FinancialController::class, 'processDeposit']);
        Route::post('financial/payments/{payment}/refund', [FinancialController::class, 'processRefund']);
        Route::get('financial/reports', [FinancialController::class, 'getReports']);
        Route::get('financial/users/{user}/payments', [FinancialController::class, 'getUserPayments']);
    });

    // Admin only routes
    Route::middleware('role:admin')->group(function () {
        // Additional admin routes can be added here
        Route::get('admin/dashboard', function () {
            return response()->json([
                'success' => true,
                'message' => 'Admin dashboard data',
                'data' => [
                    'total_auctions' => \App\Models\Auction::count(),
                    'total_lots' => \App\Models\Lot::count(),
                    'total_bids' => \App\Models\Bid::count(),
                    'total_payments' => \App\Models\Payment::count(),
                    'total_users' => \App\Models\User::count(),
                ]
            ]);
        });
    });
});
