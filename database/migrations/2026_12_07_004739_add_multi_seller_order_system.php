
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // =========================================
        // SELLER ORDERS
        // =========================================

        Schema::create('seller_orders', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->foreignId('store_id')
                ->constrained('stores')
                ->restrictOnDelete();

            $table->string('order_number')->unique();

            $table->string('store_name');

            $table->decimal('subtotal', 12, 2);

            $table->decimal('shipping_cost', 12, 2)
                ->default(0);

            $table->decimal('total', 12, 2);

            $table->string('status')
                ->default('pending_payment')
                ->index();

            $table->timestamp('processed_at')->nullable();

            $table->timestamp('received_at')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->string('completion_type')->nullable();

            $table->timestamps();

            $table->unique(['order_id', 'store_id']);
        });

        // =========================================
        // ORDER ITEMS
        // =========================================

        Schema::table('order_items', function (Blueprint $table) {

            $table->foreignId('seller_order_id')
                ->nullable()
                ->after('order_id')
                ->constrained('seller_orders')
                ->restrictOnDelete();

        });

        // =========================================
        // SHIPMENTS
        // =========================================

        Schema::table('shipments', function (Blueprint $table) {

            $table->foreignId('seller_order_id')
                ->nullable()
                ->after('order_id')
                ->unique()
                ->constrained('seller_orders')
                ->restrictOnDelete();

            $table->string('shipping_proof')->nullable();

            $table->timestamp('shipped_at')->nullable();

            $table->timestamp('estimated_arrival_at')
                ->nullable();

            $table->timestamp('auto_complete_at')
                ->nullable()
                ->index();

            $table->unsignedInteger('extension_count')
                ->default(0);

            $table->text('extension_reason')->nullable();

        });

        // =========================================
        // SHIPPING DISPUTES
        // =========================================

        Schema::create('shipping_disputes', function (Blueprint $table) {

            $table->id();

            $table->foreignId('seller_order_id')
                ->constrained('seller_orders')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('type')
                ->default('package_not_received');

            $table->text('reason');

            $table->string('evidence')->nullable();

            $table->string('previous_status');

            $table->string('status')
                ->default('open')
                ->index();

            $table->text('seller_response')->nullable();

            $table->text('admin_response')->nullable();

            $table->foreignId('resolved_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

        });

        // =========================================
        // ORDER STATUS HISTORIES
        // =========================================

        Schema::create('order_status_histories', function (Blueprint $table) {

            $table->id();

            $table->foreignId('seller_order_id')
                ->constrained('seller_orders')
                ->restrictOnDelete();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('old_status')->nullable();

            $table->string('new_status');

            $table->string('actor_type');

            $table->text('description')->nullable();

            $table->json('metadata')->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');

        Schema::dropIfExists('shipping_disputes');

        Schema::table('shipments', function (Blueprint $table) {

            $table->dropConstrainedForeignId('seller_order_id');

            $table->dropColumn([
                'shipping_proof',
                'shipped_at',
                'estimated_arrival_at',
                'auto_complete_at',
                'extension_count',
                'extension_reason',
            ]);

        });

        Schema::table('order_items', function (Blueprint $table) {

            $table->dropConstrainedForeignId('seller_order_id');

        });

        Schema::dropIfExists('seller_orders');
    }
};
