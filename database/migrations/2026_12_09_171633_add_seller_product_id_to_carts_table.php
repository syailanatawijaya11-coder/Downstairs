
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Membuat index pengganti untuk user_id
        Schema::table('carts', function (Blueprint $table) {
            $table->index('user_id', 'carts_user_id_index');
        });

        // Menghapus unique index lama
        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique('carts_user_id_product_id_unique');
        });

        // Menambahkan relasi produk reseller
        Schema::table('carts', function (Blueprint $table) {
            $table->foreignId('seller_product_id')
                ->nullable()
                ->after('product_id')
                ->constrained('seller_products')
                ->cascadeOnDelete();
        });

        // Membuat unique index baru
        Schema::table('carts', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'product_id', 'seller_product_id'],
                'carts_user_product_seller_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropUnique('carts_user_product_seller_unique');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropForeign(['seller_product_id']);
            $table->dropColumn('seller_product_id');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->unique(
                ['user_id', 'product_id'],
                'carts_user_id_product_id_unique'
            );
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropIndex('carts_user_id_index');
        });
    }
};
