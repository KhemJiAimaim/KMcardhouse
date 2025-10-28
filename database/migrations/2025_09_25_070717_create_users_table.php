<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('role');
            $table->string('phone')->nullable();
            $table->string('image_path')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->timestamps();
        });

        DB::table('users')->insert([
            [
                'name' => 'Admin User',
                'role' => 2,
                'phone' => '0123456789',
                'image_path' => null,
                'email' => 'admin@example.com',
                'email_verified_at' => now(),
                'password' => Hash::make('admin'), // รหัสผ่านที่เข้ารหัสแล้ว
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
