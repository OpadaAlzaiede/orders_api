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
        Schema::table('orders', function (Blueprint $table) {
            if(!Schema::hasIndex('orders', 'orders_user_id_created_at_total_idx'))
            {
                $table->index(['user_id', 'created_at', 'total'], 'orders_user_id_created_at_total_idx');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if(Schema::hasIndex('orders', 'orders_user_id_created_at_total_idx'))
            {
                $table->dropIndex('orders_user_id_created_at_total_idx');
            }
        });
    }
};
