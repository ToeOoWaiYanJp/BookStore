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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('country');
            $table->string('township');
            $table->string('address');
            $table->string('zip_code');
            $table->string('email');
            $table->string('phone');
            $table->string('discount_code')->nullable();
            $table->decimal('total',10,2);
            $table->enum('payment',['card','cod']);
            $table->boolean('paid')->default(false);
            $table->string('session_id')->unique('session_id')->nullable();
            $table->string('delivery_option')->nullable();
            $table->boolean('status')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order');
    }
};
