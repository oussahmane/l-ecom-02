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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('baladiya')->nullable()->after('city');
            $table->text('address')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->string('postal_code')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('baladiya');
            $table->text('address')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('postal_code')->nullable(false)->change();
        });
    }
};
