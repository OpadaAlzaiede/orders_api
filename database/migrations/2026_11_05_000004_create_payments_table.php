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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            // One order can have several payment attempts (failed, then succeeded).
            $table->foreignId('order_id')->constrained();
            $table->decimal('amount', 12, 2);
            // Allowed values live in App\Enums\PaymentStatus.
            $table->string('status', 20);
            $table->string('provider', 32);
            $table->string('provider_reference')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
