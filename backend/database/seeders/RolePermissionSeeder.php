<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Auction permissions
            'view-auctions',
            'create-auctions',
            'edit-auctions',
            'delete-auctions',
            'start-auctions',
            'pause-auctions',
            'complete-auctions',

            // Lot permissions
            'view-lots',
            'create-lots',
            'edit-lots',
            'delete-lots',
            'activate-lots',
            'mark-lots-sold',
            'withdraw-lots',
            'evaluate-lots',
            'validate-lots',

            // Bid permissions
            'view-bids',
            'create-bids',
            'edit-bids',
            'delete-bids',
            'cancel-bids',

            // Payment permissions
            'view-payments',
            'create-payments',
            'edit-payments',
            'delete-payments',
            'process-payments',
            'complete-payments',
            'fail-payments',
            'refund-payments',
            'create-invoices',
            'view-invoices',

            // User permissions
            'view-users',
            'create-users',
            'edit-users',
            'delete-users',
            'assign-roles',
            'register-buyers',
            'register-sellers',
            'approve-registrations',
            'assign-bidding-numbers',

            // Department permissions
            'view-departments',
            'manage-departments',
            'assign-departments',

            // Financial permissions
            'view-financial-reports',
            'manage-deposits',
            'process-refunds',

            // Category permissions
            'view-categories',
            'create-categories',
            'edit-categories',
            'delete-categories',

            // Admin permissions
            'view-dashboard',
            'manage-system',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission, 'guard_name' => 'web']);
        }

        // Create roles and assign permissions
        $adminRole = Role::create(['name' => 'admin', 'guard_name' => 'web']);
        $adminRole->givePermissionTo(Permission::all());

        $auctioneerRole = Role::create(['name' => 'auctioneer', 'guard_name' => 'web']);
        $auctioneerRole->givePermissionTo([
            'view-auctions',
            'create-auctions',
            'edit-auctions',
            'start-auctions',
            'pause-auctions',
            'complete-auctions',
            'view-lots',
            'create-lots',
            'edit-lots',
            'activate-lots',
            'mark-lots-sold',
            'view-bids',
            'create-bids',
            'edit-bids',
            'view-payments',
            'create-payments',
            'edit-payments',
            'process-payments',
            'complete-payments',
            'fail-payments',
            'refund-payments',
            'view-categories',
            'create-categories',
            'edit-categories',
            'view-dashboard',
        ]);

        // Registration Department roles
        $registrationManagerRole = Role::create(['name' => 'registration_manager', 'guard_name' => 'web']);
        $registrationManagerRole->givePermissionTo([
            'view-users',
            'create-users',
            'edit-users',
            'register-buyers',
            'register-sellers',
            'approve-registrations',
            'assign-bidding-numbers',
            'view-lots',
            'evaluate-lots',
            'validate-lots',
            'view-departments',
            'view-dashboard',
        ]);

        $registrationStaffRole = Role::create(['name' => 'registration_staff', 'guard_name' => 'web']);
        $registrationStaffRole->givePermissionTo([
            'view-users',
            'register-buyers',
            'register-sellers',
            'assign-bidding-numbers',
            'view-lots',
            'evaluate-lots',
            'validate-lots',
            'view-dashboard',
        ]);

        // Financial Department roles
        $financialManagerRole = Role::create(['name' => 'financial_manager', 'guard_name' => 'web']);
        $financialManagerRole->givePermissionTo([
            'view-payments',
            'create-payments',
            'edit-payments',
            'process-payments',
            'complete-payments',
            'fail-payments',
            'refund-payments',
            'create-invoices',
            'view-invoices',
            'view-financial-reports',
            'manage-deposits',
            'process-refunds',
            'view-departments',
            'view-dashboard',
        ]);

        $financialStaffRole = Role::create(['name' => 'financial_staff', 'guard_name' => 'web']);
        $financialStaffRole->givePermissionTo([
            'view-payments',
            'create-payments',
            'edit-payments',
            'process-payments',
            'complete-payments',
            'create-invoices',
            'view-invoices',
            'view-dashboard',
        ]);

        $consignorRole = Role::create(['name' => 'consignor', 'guard_name' => 'web']);
        $consignorRole->givePermissionTo([
            'view-auctions',
            'view-lots',
            'create-lots',
            'edit-lots',
            'withdraw-lots',
            'view-bids',
            'view-payments',
            'create-payments',
            'view-categories',
        ]);

        $bidderRole = Role::create(['name' => 'bidder', 'guard_name' => 'web']);
        $bidderRole->givePermissionTo([
            'view-auctions',
            'view-lots',
            'view-bids',
            'create-bids',
            'edit-bids',
            'cancel-bids',
            'view-payments',
            'create-payments',
            'edit-payments',
            'view-categories',
        ]);
    }
}
