<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_tracking_histories', function (Blueprint $table) {
            $table->id('Order_Tracking_History_ID');
            $table->unsignedBigInteger('Order_ID');
            $table->unsignedBigInteger('User_ID')->nullable();
            $table->string('status');
            $table->string('title');
            $table->text('message')->nullable();
            $table->timestamps();

            $table->foreign('Order_ID')->references('Order_ID')->on('orders')->cascadeOnDelete();
            $table->foreign('User_ID')->references('User_ID')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_tracking_histories');
    }
};
