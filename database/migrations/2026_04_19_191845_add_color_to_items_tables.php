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
        Schema::table('cart_items', function (Blueprint $table) {
            $table->foreignId('product_color_id')->nullable()->after('product_size_id')->constrained('product_colors')->onDelete('set null');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('product_color_id')->nullable()->after('product_size_id')->constrained('product_colors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropForeign(['product_color_id']);
            $table->dropColumn('product_color_id');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['product_color_id']);
            $table->dropColumn('product_color_id');
        });
    }
};
