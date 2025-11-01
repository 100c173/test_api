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
        Schema::create('embeddings', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'product' or 'restaurant'
            $table->unsignedBigInteger('ref_id'); // product_id or restaurant_id
            $table->json('vector'); // store the embedding array as JSON
            $table->json('metadata')->nullable(); // optional meta like category, price
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('embeddings');
    }
};
