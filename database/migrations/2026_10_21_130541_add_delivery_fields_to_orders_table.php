<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('delivery_type', 20)->default('delivery')->after('order_number');
            $table->decimal('latitude', 10, 8)->nullable()->after('customer_address');
            $table->decimal('longitude', 11, 8)->nullable()->after('latitude');
            $table->string('maps_url', 500)->nullable()->after('longitude');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_type', 'latitude', 'longitude', 'maps_url']);
        });
    }
};
