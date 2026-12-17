
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MENAMBAHKAN LOGO TOKO
        if (!Schema::hasColumn('users', 'store_logo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('store_logo')->nullable()->after('store_name');
            });
        }

        // MENAMBAHKAN SELLER ID PADA ITEM PESANAN
        if (!Schema::hasColumn('order_items', 'seller_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->foreignId('seller_id')
                    ->nullable()
                    ->after('product_id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('order_items', 'seller_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->dropConstrainedForeignId('seller_id');
            });
        }

        if (Schema::hasColumn('users', 'store_logo')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('store_logo');
            });
        }
    }
};
