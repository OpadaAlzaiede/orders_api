<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * No secondary indexes on status or created_at on purpose: week 1 runs
     * EXPLAIN on the typical queries first, and indexes are added in week 2.
     * Note: the user_id foreign key creates an index automatically (InnoDB
     * requires one on every foreign key column).
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            // A string, not a MySQL ENUM: adding a status later needs no ALTER TABLE.
            // The allowed values live in App\Enums\OrderStatus.
            $table->string('status', 20)->default('pending');
            $table->decimal('total', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
