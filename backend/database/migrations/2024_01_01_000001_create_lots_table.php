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
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->string('lot_number')->unique();
            $table->string('title');
            $table->text('description');
            $table->decimal('estimated_low', 15, 2)->nullable();
            $table->decimal('estimated_high', 15, 2)->nullable();
            $table->decimal('starting_price', 15, 2);
            $table->decimal('reserve_price', 15, 2)->nullable();
            $table->decimal('current_bid', 15, 2)->nullable();
            $table->decimal('bid_increment', 15, 2)->default(1.00);
            $table->enum('status', ['pending', 'active', 'sold', 'passed', 'withdrawn'])->default('pending');
            $table->json('images')->nullable();
            $table->json('provenance')->nullable();
            $table->text('condition_report')->nullable();
            $table->string('dimensions')->nullable();
            $table->string('medium')->nullable();
            $table->string('year_created')->nullable();
            $table->string('artist')->nullable();
            $table->foreignId('consignor_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
