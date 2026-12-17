<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('room_ideas', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 100);
            $table->text('description');
            $table->string('image');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('room_idea_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_idea_id')
                ->constrained('room_ideas')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->timestamps();
            $table->unique(['room_idea_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_idea_product');
        Schema::dropIfExists('room_ideas');
    }
};