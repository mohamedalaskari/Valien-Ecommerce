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
        Schema::create('spin_entry_rewards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('spin_entry_id')
                ->constrained('spin_entries')
                ->cascadeOnDelete();

            $table->enum('type', [
                'coupon',
                'discount',
                'free_shipping',
                'none'
            ]);

            $table->foreignId('coupon_id')
                ->nullable()
                ->constrained('coupons')
                ->nullOnDelete();

            $table->decimal('discount_value', 10, 2)->nullable();
            $table->enum('discount_type', ['fixed', 'percent'])->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spin_entry_rewards');
    }
};
