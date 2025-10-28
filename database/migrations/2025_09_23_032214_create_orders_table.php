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
            $table->string('number_order')->unique(); // #00001
            $table->string('tracking_number')->nullable();
            $table->unsignedBigInteger('transport_id')->nullable();
            $table->unsignedBigInteger('product_id'); // FK -> products
            $table->unsignedBigInteger('status_id');  // สถานะ (enum/id)
            $table->decimal('price', 10, 2);
            $table->integer('discount_percent')->default(0);
            $table->decimal('special_discount', 10, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('total_all', 12, 2)->default(0);
            $table->decimal('discount_all', 12, 2)->default(0);
            $table->text('detail')->nullable();
            $table->string('thumbnail_slip')->nullable();
            $table->json('customer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
