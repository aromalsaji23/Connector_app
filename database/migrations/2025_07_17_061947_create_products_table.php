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
    Schema::create('products', function (Blueprint $table) {
        $table->id(); // Local Laravel ID
        $table->string('shopify_product_id')->unique(); // Shopify Product ID
        $table->string('title'); // Product title
        $table->decimal('price', 10, 2)->nullable(); // Product price
        $table->json('metafields')->nullable(); // Metafields stored as JSON
        $table->timestamps(); // created_at & updated_at
    });
}

};
