<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spin_entries', function (Blueprint $table) {
            $table->id();

            $table->string('label');
            $table->string('color')->default('blue');
            $table->unsignedTinyInteger('weight')->default(1);

            $table->boolean('is_active')->default(true);

            $table->foreignId('user_id')->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->boolean('is_used')->default(false);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spin_entries');
    }
};
