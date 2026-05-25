<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('shipping_status', ['pending', 'shipped', 'out_for_delivery', 'delivered'])
                ->default('pending')
                ->after('order_status');
            $table->string('courier')->nullable()->after('shipping_status');
            $table->string('tracking_number')->nullable()->after('courier');
            $table->string('tracking_url')->nullable()->after('tracking_number');
            $table->timestamp('shipped_at')->nullable()->after('tracking_url');
            $table->date('estimated_delivery_date')->nullable()->after('shipped_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_status',
                'courier',
                'tracking_number',
                'tracking_url',
                'shipped_at',
                'estimated_delivery_date',
            ]);
        });
    }
};
