<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('voucher_type', 50)->nullable()->after('discount');
            $table->string('voucher_label', 150)->nullable()->after('voucher_type');
            $table->unsignedInteger('voucher_cycle')->nullable()->after('voucher_label');
            $table->decimal('shipping_discount', 15, 2)->default(0)->after('shipping_cost');

            $table->index(['user_id', 'voucher_cycle', 'voucher_type'], 'orders_user_voucher_cycle_idx');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_voucher_cycle_idx');
            $table->dropColumn([
                'voucher_type',
                'voucher_label',
                'voucher_cycle',
                'shipping_discount',
            ]);
        });
    }
};
