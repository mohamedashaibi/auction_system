<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('bidding_number')->nullable()->unique()->after('email');
            $table->enum('registration_status', ['pending', 'approved', 'rejected', 'suspended'])->default('pending')->after('status');
            $table->text('registration_notes')->nullable()->after('registration_status');
            $table->foreignId('registered_by')->nullable()->constrained('users')->after('registration_notes');
            $table->timestamp('registered_at')->nullable()->after('registered_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['bidding_number', 'registration_status', 'registration_notes', 'registered_by', 'registered_at']);
        });
    }
};
