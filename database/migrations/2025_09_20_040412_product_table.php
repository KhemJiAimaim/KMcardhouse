<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   public function up(): void
        {
            Schema::create('products', function (Blueprint $table) {
                $table->id();
                $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
                $table->foreignId('type_id')->constrained('types')->cascadeOnDelete();

                $table->text('tag_ids')->nullable(); // เก็บ [1,2,3]
                $table->string('codeProduct')->unique();

                $table->text('theme')->nullable();
                $table->string('thumbnail')->nullable();
                $table->string('thumbnail_sub')->nullable();
                $table->json('images')->nullable();
                $table->text('description')->nullable();
                $table->decimal('price', 10, 2)->default(0);
                $table->boolean('display')->default(0);

                $table->timestamps();
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
