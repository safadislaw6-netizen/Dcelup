<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_settings', function (Blueprint $table) {
            $table->unsignedInteger('voucher_purchases_per_cycle')
                ->default(10)
                ->after('extra_shipping_fee_per_km');
        });

        Schema::create('voucher_settings', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->unique();
            $table->string('title', 150);
            $table->string('category', 80);
            $table->decimal('amount', 15, 2)->default(5000);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();

        DB::table('voucher_settings')->insert([
            [
                'type' => 'shipping_5000',
                'title' => 'Voucher Gratis Ongkir',
                'category' => 'Gratis Ongkir',
                'amount' => 5000,
                'description' => 'Potongan biaya pengiriman otomatis per akun tanpa kode voucher. Berlaku 1 kali pakai untuk pengguna baru, hangus setelah dipakai atau saat mencapai 10 kali pembelian, lalu terbuka lagi setelah 10 kali pembelian.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'type' => 'food_5000',
                'title' => 'Voucher Potongan Harga Makanan',
                'category' => 'Potongan Makanan',
                'amount' => 5000,
                'description' => 'Potongan harga makanan otomatis per akun tanpa kode voucher. Berlaku 1 kali pakai untuk pengguna baru, hangus setelah dipakai atau saat mencapai 10 kali pembelian, lalu terbuka lagi setelah 10 kali pembelian.',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('voucher_settings');

        Schema::table('store_settings', function (Blueprint $table) {
            $table->dropColumn('voucher_purchases_per_cycle');
        });
    }
};
