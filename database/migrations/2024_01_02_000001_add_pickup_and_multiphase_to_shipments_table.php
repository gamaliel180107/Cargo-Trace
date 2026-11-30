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
        Schema::table('shipments', function (Blueprint $table) {
            // Sender Biodata
            $table->string('sender_name')->nullable();
            $table->string('sender_email')->nullable();
            $table->string('sender_city')->nullable();
            $table->integer('item_quantity')->default(1);

            // Distance & Phase 1 Pricing (Rp 1.500 / km)
            $table->decimal('distance_km', 10, 2)->default(10.00);
            $table->decimal('rate_per_km', 10, 2)->default(1500.00);
            $table->decimal('phase1_cost', 12, 2)->default(15000.00);
            $table->boolean('phase1_paid')->default(false);
            $table->dateTime('phase1_paid_at')->nullable();

            // International Dispatch & Phase 2 Pricing
            $table->boolean('is_international')->default(true);
            $table->decimal('phase2_cost', 12, 2)->default(2500000.00);
            $table->boolean('phase2_paid')->default(false);
            $table->dateTime('phase2_paid_at')->nullable();

            // Fleet & Pickup Lifecycle Stage
            $table->string('pickup_status', 50)->default('WAITING_PAYMENT');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn([
                'sender_name',
                'sender_email',
                'sender_city',
                'item_quantity',
                'distance_km',
                'rate_per_km',
                'phase1_cost',
                'phase1_paid',
                'phase1_paid_at',
                'is_international',
                'phase2_cost',
                'phase2_paid',
                'phase2_paid_at',
                'pickup_status',
            ]);
        });
    }
};
