<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grocery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('grocery_categories')->cascadeOnDelete();
            $table->string('name', 120);
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 24)->default('pcs');
            $table->unsignedBigInteger('estimated_price')->default(0);
            $table->boolean('is_purchased')->default(false);
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grocery_items');
    }
};
