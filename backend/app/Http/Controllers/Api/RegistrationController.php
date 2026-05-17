<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lot;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class RegistrationController extends Controller
{
    /**
     * Display a listing of users pending registration.
     */
    public function index(Request $request)
    {
        $this->authorize('view-users', User::class);

        $query = User::with(['registeredBy', 'departments']);

        // Filter by registration status
        if ($request->has('registration_status')) {
            $query->where('registration_status', $request->registration_status);
        }

        // Filter by role
        if ($request->has('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        // Search by name, email, or bidding number
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('bidding_number', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $users
        ]);
    }

    /**
     * Register a new buyer.
     */
    public function registerBuyer(Request $request)
    {
        $this->authorize('register-buyers', User::class);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'active',
            'registration_status' => 'pending',
            'registered_by' => $request->user()->id,
            'registered_at' => now(),
        ]);

        $user->assignRole('bidder');

        return response()->json([
            'success' => true,
            'message' => 'Buyer registered successfully and pending approval',
            'data' => $user
        ], 201);
    }

    /**
     * Register a new seller/consignor.
     */
    public function registerSeller(Request $request)
    {
        $this->authorize('register-sellers', User::class);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'date_of_birth' => 'required|date|before:today',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'postal_code' => $request->postal_code,
            'date_of_birth' => $request->date_of_birth,
            'status' => 'active',
            'registration_status' => 'pending',
            'registered_by' => $request->user()->id,
            'registered_at' => now(),
        ]);

        $user->assignRole('consignor');

        return response()->json([
            'success' => true,
            'message' => 'Seller registered successfully and pending approval',
            'data' => $user
        ], 201);
    }

    /**
     * Approve user registration.
     */
    public function approveRegistration(Request $request, User $user)
    {
        $this->authorize('approve-registrations', User::class);

        $validator = Validator::make($request->all(), [
            'registration_notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'registration_status' => 'approved',
            'registration_notes' => $request->registration_notes,
        ]);

        // Generate bidding number for buyers
        if ($user->hasRole('bidder') && !$user->hasBiddingNumber()) {
            $user->update([
                'bidding_number' => $user->generateBiddingNumber()
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'User registration approved successfully',
            'data' => $user->load(['registeredBy', 'departments'])
        ]);
    }

    /**
     * Reject user registration.
     */
    public function rejectRegistration(Request $request, User $user)
    {
        $this->authorize('approve-registrations', User::class);

        $validator = Validator::make($request->all(), [
            'registration_notes' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $user->update([
            'registration_status' => 'rejected',
            'registration_notes' => $request->registration_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'User registration rejected',
            'data' => $user->load(['registeredBy', 'departments'])
        ]);
    }

    /**
     * Assign bidding number to user.
     */
    public function assignBiddingNumber(Request $request, User $user)
    {
        $this->authorize('assign-bidding-numbers', User::class);

        if ($user->hasBiddingNumber()) {
            return response()->json([
                'success' => false,
                'message' => 'User already has a bidding number'
            ], 400);
        }

        $user->update([
            'bidding_number' => $user->generateBiddingNumber()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bidding number assigned successfully',
            'data' => $user
        ]);
    }

    /**
     * Evaluate a lot.
     */
    public function evaluateLot(Request $request, Lot $lot)
    {
        $this->authorize('evaluate-lots', Lot::class);

        $validator = Validator::make($request->all(), [
            'estimated_low' => 'required|numeric|min:0',
            'estimated_high' => 'required|numeric|min:0|gte:estimated_low',
            'starting_price' => 'required|numeric|min:0',
            'reserve_price' => 'nullable|numeric|min:0',
            'evaluation_notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $lot->update([
            'estimated_low' => $request->estimated_low,
            'estimated_high' => $request->estimated_high,
            'starting_price' => $request->starting_price,
            'reserve_price' => $request->reserve_price,
            'condition_report' => $request->evaluation_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lot evaluated successfully',
            'data' => $lot
        ]);
    }

    /**
     * Validate a lot.
     */
    public function validateLot(Request $request, Lot $lot)
    {
        $this->authorize('validate-lots', Lot::class);

        $validator = Validator::make($request->all(), [
            'validation_status' => 'required|in:approved,rejected',
            'validation_notes' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        $status = $request->validation_status === 'approved' ? 'pending' : 'withdrawn';
        
        $lot->update([
            'status' => $status,
            'condition_report' => $request->validation_notes,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lot validation completed',
            'data' => $lot
        ]);
    }
}
