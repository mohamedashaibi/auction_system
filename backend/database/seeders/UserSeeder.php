<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Department;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get departments
        $registrationDept = Department::where('code', 'REG')->first();
        $auctionDept = Department::where('code', 'AUCT')->first();
        $financialDept = Department::where('code', 'FIN')->first();

        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0100',
            'address' => '123 Admin Street',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10001',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_at' => now(),
        ]);
        $admin->assignRole('admin');

        // Create auctioneer user
        $auctioneer = User::create([
            'name' => 'John Auctioneer',
            'email' => 'auctioneer@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0101',
            'address' => '456 Auction Avenue',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10002',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $auctioneer->assignRole('auctioneer', 'web');
        $auctioneer->departments()->attach($auctionDept->id, [
            'position' => 'Senior Auctioneer',
            'is_primary' => true,
            'assigned_at' => now(),
        ]);

        // Create consignor user
        $consignor = User::create([
            'name' => 'Jane Consignor',
            'email' => 'consignor@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0102',
            'address' => '789 Consignor Court',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10003',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $consignor->assignRole('consignor', 'web');

        // Create bidder users
        $bidder1 = User::create([
            'name' => 'Bob Bidder',
            'email' => 'bidder1@auctionhouse.com',
            'password' => Hash::make('password'),
            'bidding_number' => 'BN20240001',
            'phone' => '+1-555-0103',
            'address' => '321 Bidder Boulevard',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10004',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $bidder1->assignRole('bidder', 'web');

        $bidder2 = User::create([
            'name' => 'Alice Collector',
            'email' => 'bidder2@auctionhouse.com',
            'password' => Hash::make('password'),
            'bidding_number' => 'BN20240002',
            'phone' => '+1-555-0104',
            'address' => '654 Collector Circle',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10005',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $bidder2->assignRole('bidder', 'web');

        // Create Registration Department users
        $regManager = User::create([
            'name' => 'Sarah Registration Manager',
            'email' => 'reg.manager@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0105',
            'address' => '100 Registration Street',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10006',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $regManager->assignRole('registration_manager', 'web');
        $regManager->departments()->attach($registrationDept->id, [
            'position' => 'Registration Manager',
            'is_primary' => true,
            'assigned_at' => now(),
        ]);

        $regStaff = User::create([
            'name' => 'Mike Registration Staff',
            'email' => 'reg.staff@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0106',
            'address' => '101 Registration Street',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10007',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $regManager->id,
            'registered_at' => now(),
        ]);
        $regStaff->assignRole('registration_staff', 'web');
        $regStaff->departments()->attach($registrationDept->id, [
            'position' => 'Registration Staff',
            'is_primary' => true,
            'assigned_at' => now(),
        ]);

        // Create Financial Department users
        $finManager = User::create([
            'name' => 'David Financial Manager',
            'email' => 'fin.manager@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0107',
            'address' => '200 Financial Avenue',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10008',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $admin->id,
            'registered_at' => now(),
        ]);
        $finManager->assignRole('financial_manager', 'web');
        $finManager->departments()->attach($financialDept->id, [
            'position' => 'Financial Manager',
            'is_primary' => true,
            'assigned_at' => now(),
        ]);

        $finStaff = User::create([
            'name' => 'Lisa Financial Staff',
            'email' => 'fin.staff@auctionhouse.com',
            'password' => Hash::make('password'),
            'phone' => '+1-555-0108',
            'address' => '201 Financial Avenue',
            'city' => 'New York',
            'state' => 'NY',
            'country' => 'USA',
            'postal_code' => '10009',
            'status' => 'active',
            'registration_status' => 'approved',
            'registered_by' => $finManager->id,
            'registered_at' => now(),
        ]);
        $finStaff->assignRole('financial_staff', 'web');
        $finStaff->departments()->attach($financialDept->id, [
            'position' => 'Financial Staff',
            'is_primary' => true,
            'assigned_at' => now(),
        ]);

        // Create additional sample users
        User::factory(20)->create()->each(function ($user) {
            $roles = ['bidder', 'consignor'];
            $user->assignRole($roles[array_rand($roles)], 'web');
        });
    }
}
