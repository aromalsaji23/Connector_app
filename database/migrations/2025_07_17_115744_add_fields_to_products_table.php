<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'shopify_product_id')) {
                $table->bigInteger('shopify_product_id')->unique()->after('id');
            }
            if (!Schema::hasColumn('products', 'title')) {
                $table->string('title')->after('shopify_product_id');
            }
            if (!Schema::hasColumn('products', 'price')) {
                $table->string('price')->nullable()->after('title');
            }
            if (!Schema::hasColumn('products', 'metafields')) {
                $table->longText('metafields')->nullable()->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'shopify_product_id')) {
                $table->dropColumn('shopify_product_id');
            }
            if (Schema::hasColumn('products', 'title')) {
                $table->dropColumn('title');
            }
            if (Schema::hasColumn('products', 'price')) {
                $table->dropColumn('price');
            }
            if (Schema::hasColumn('products', 'metafields')) {
                $table->dropColumn('metafields');
            }
        });
    }
};
