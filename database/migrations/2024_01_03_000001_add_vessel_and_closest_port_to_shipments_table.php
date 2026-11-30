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
            $table->string('closest_port_name')->nullable()->after('sender_city');
            $table->string('vessel_name')->nullable()->after('carrier_id');
            $table->string('voyage_code')->nullable()->after('vessel_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropColumn(['closest_port_name', 'vessel_name', 'voyage_code']);
        });
    }
};
