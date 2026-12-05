<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotions', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();

            $table->enum('type', [
                'percentage',
                'fixed',
            ])->default('percentage');

            $table->decimal('value', 15, 2);

            $table->decimal('minimum_purchase', 15, 2)
                ->default(0);

            $table->decimal('maximum_discount', 15, 2)
                ->nullable();

            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->string('banner')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index('is_active');
            $table->index(['start_at', 'end_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');
    }
};
