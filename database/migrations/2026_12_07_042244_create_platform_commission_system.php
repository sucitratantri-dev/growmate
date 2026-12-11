
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // KOMISI SETIAP PRODUK

        Schema::table('order_items', function (Blueprint $table) {

            $table->decimal('commission_rate', 5, 2)
                ->nullable();

            $table->decimal('commission_amount', 15, 2)
                ->nullable();

            $table->decimal('seller_net_amount', 15, 2)
                ->nullable();

        });

        // TOTAL KOMISI SETIAP TOKO

        Schema::table('seller_orders', function (Blueprint $table) {

            $table->decimal('commission_total', 15, 2)
                ->nullable();

            $table->decimal('seller_net_total', 15, 2)
                ->nullable();

        });

        // CATATAN PENDAPATAN PLATFORM

        Schema::create('platform_commissions', function (Blueprint $table) {

            $table->id();

            $table->string('reference_number')
                ->unique();

            $table->foreignId('order_item_id')
                ->unique()
                ->constrained('order_items')
                ->restrictOnDelete();

            $table->foreignId('seller_order_id')
                ->constrained('seller_orders')
                ->restrictOnDelete();

            $table->foreignId('store_id')
                ->constrained('stores')
                ->restrictOnDelete();

            $table->string('store_name');

            $table->string('product_name');

            $table->unsignedInteger('quantity');

            $table->decimal('product_subtotal', 15, 2);

            $table->decimal('commission_rate', 5, 2);

            $table->decimal('commission_amount', 15, 2);

            $table->decimal('seller_net_amount', 15, 2);

            $table->string('status')
                ->default('pending')
                ->index();

            $table->timestamp('recognized_at')
                ->nullable();

            $table->timestamp('reversed_at')
                ->nullable();

            $table->text('reversal_reason')
                ->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_commissions');

        Schema::table('seller_orders', function (Blueprint $table) {

            $table->dropColumn([
                'commission_total',
                'seller_net_total',
            ]);

        });

        Schema::table('order_items', function (Blueprint $table) {

            $table->dropColumn([
                'commission_rate',
                'commission_amount',
                'seller_net_amount',
            ]);

        });
    }
};
