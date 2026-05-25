<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_notifications', function (Blueprint $table) {
            $table->id('User_Notification_ID');
            $table->unsignedBigInteger('User_ID');
            $table->unsignedBigInteger('Order_ID')->nullable();
            $table->string('type')->default('payment');
            $table->string('title');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->foreign('User_ID')->references('User_ID')->on('users')->cascadeOnDelete();
            $table->foreign('Order_ID')->references('Order_ID')->on('orders')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
