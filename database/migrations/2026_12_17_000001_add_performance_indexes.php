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
        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'is_featured', 'display_order'], 'products_active_featured_order_idx');
            $table->index(['is_active', 'category_id'], 'products_active_category_idx');
            $table->index(['influencer_id', 'is_active', 'is_featured'], 'products_influencer_active_featured_idx');
            $table->index(['influencer_id', 'is_active', 'is_trending'], 'products_influencer_active_trending_idx');
        });

        Schema::table('clicks', function (Blueprint $table) {
            $table->index(['influencer_id', 'created_at'], 'clicks_influencer_created_idx');
            $table->index(['product_id', 'created_at'], 'clicks_product_created_idx');
            $table->index('affiliate_link_id', 'clicks_affiliate_link_idx');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->index(['is_active', 'display_order'], 'banners_active_order_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->index(['is_active', 'name'], 'categories_active_name_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_active_featured_order_idx');
            $table->dropIndex('products_active_category_idx');
            $table->dropIndex('products_influencer_active_featured_idx');
            $table->dropIndex('products_influencer_active_trending_idx');
        });

        Schema::table('clicks', function (Blueprint $table) {
            $table->dropIndex('clicks_influencer_created_idx');
            $table->dropIndex('clicks_product_created_idx');
            $table->dropIndex('clicks_affiliate_link_idx');
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropIndex('banners_active_order_idx');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_active_name_idx');
        });
    }
};
