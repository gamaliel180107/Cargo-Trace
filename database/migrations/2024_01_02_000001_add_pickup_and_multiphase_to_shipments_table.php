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
            $table->string('sender_name')->nullable()->after('customer_id');
            $table->string('sender_email')->nullable()->after('sender_name');
            $table->string('sender_city')->nullable()->after('sender_email');
            $table->integer('item_quantity')->default(1)->after('cargo_type');

            // Distance & Phase 1 Pricing (Rp 1.500 / km)
            $table->decimal('distance_km', 10, 2)->default(10.00)->after('volume_cbm');
            $table->decimal('rate_per_km', 10, 2)->default(1500.00)->after('distance_km');
            $table->decimal('phase1_cost', 12, 2)->default(15000.00)->after('rate_per_km');
            $table->boolean('phase1_paid')->default(false)->after('phase1_cost');
            $table->dateTime('phase1_paid_at')->nullable()->after('phase1_paid');

            // International Dispatch & Phase 2 Pricing
            $table->boolean('is_international')->default(true)->after('phase1_paid_at');
            $table->decimal('phase2_cost', 12, 2)->default(2500000.00)->after('is_international');
            $table->boolean('phase2_paid')->default(false)->after('phase2_cost');
            $table->dateTime('phase2_paid_at')->nullable()->after('phase2_paid');

            // Fleet & Pickup Lifecycle Stage
            $table->string('pickup_status', 50)->default('WAITING_PAYMENT')->after('phase2_paid_at');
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
