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
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number', 50)->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('carrier_id')->constrained('carriers')->onDelete('restrict');
            $table->foreignId('origin_location_id')->constrained('locations')->onDelete('restrict');
            $table->foreignId('destination_location_id')->constrained('locations')->onDelete('restrict');
            
            // Cargo metrics
            $table->string('cargo_type');
            $table->decimal('weight_kg', 12, 2);
            $table->decimal('volume_cbm', 10, 2)->nullable();
            
            // Schedules
            $table->dateTime('expected_departure');
            $table->dateTime('expected_arrival');
            $table->dateTime('estimated_arrival')->nullable();
            
            // Status and Delay tracking
            $table->enum('current_status', [
                'CREATED',
                'BOOKED',
                'PICKED_UP',
                'IN_TRANSIT',
                'DELIVERED',
                'CANCELLED'
            ])->default('CREATED');
            
            $table->boolean('is_delayed')->default(false);
            $table->decimal('delay_hours', 8, 2)->default(0.00);
            $table->enum('delay_severity', ['LOW', 'MEDIUM', 'HIGH'])->nullable();
            $table->string('delay_reason')->nullable();
            
            $table->timestamps();

            // Strategic Performance Indexes
            $table->index('customer_id');
            $table->index('carrier_id');
            $table->index('origin_location_id');
            $table->index('destination_location_id');
            $table->index('current_status');
            $table->index('is_delayed');
            $table->index('expected_departure');
            $table->index('expected_arrival');
            $table->index(['current_status', 'is_delayed']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
