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
        Schema::create('bids', function (Blueprint $table) {
            $table->id();
            $table->decimal('amount', 15, 2);
            $table->enum('type', ['manual', 'auto', 'proxy'])->default('manual');
            $table->enum('status', ['active', 'outbid', 'winning', 'cancelled'])->default('active');
            $table->datetime('bid_time');
            $table->text('notes')->nullable();
            $table->foreignId('bidder_id')->constrained('users');
            $table->foreignId('lot_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
