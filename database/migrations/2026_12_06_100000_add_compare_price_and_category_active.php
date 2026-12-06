<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('compare_price', 10, 2)->nullable()->after('price');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->text('description')->nullable()->after('slug');
            $table->boolean('is_active')->default(true)->after('image');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('stock_restored')->default(false)->after('shipping_postal_code');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('compare_price');
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['description', 'is_active']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('stock_restored');
        });
    }
};
