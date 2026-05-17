<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'name' => 'Registration Department',
                'code' => 'REG',
                'description' => 'Responsible for lot items validation and evaluation, registering sellers and buyers, and assigning bidding numbers.',
                'color' => '#10B981', // Green
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Auction Department',
                'code' => 'AUCT',
                'description' => 'Manages auctions, bidding processes, and auctioneers.',
                'color' => '#F59E0B', // Amber
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Financial Department',
                'code' => 'FIN',
                'description' => 'Handles deposits, payments, invoicing, and financial transactions.',
                'color' => '#3B82F6', // Blue
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($departments as $departmentData) {
            Department::create($departmentData);
        }
    }
}
