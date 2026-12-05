<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->decimal('free_shipping_radius_km', 8, 2)->default(2.00)->after('maps_url');
            $table->decimal('extra_shipping_fee_per_km', 12, 2)->default(3000.00)->after('free_shipping_radius_km');
        });
    }

    public function down(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn(['free_shipping_radius_km', 'extra_shipping_fee_per_km']);
        });
    }
};
