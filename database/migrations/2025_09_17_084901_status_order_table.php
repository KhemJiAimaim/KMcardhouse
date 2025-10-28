<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_order', function (Blueprint $table) {
            $table->id();
            $table->string('title'); 
            $table->boolean('display')->default(1); // แสดง/ซ่อน
            $table->timestamps();          // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_order');
    }
};