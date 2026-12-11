
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->string('phone')->nullable();
            $t->string('role')->default('customer');
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('sku')->unique();
            $t->text('description')->nullable();
            $t->decimal('price', 12, 2);
            $t->unsignedInteger('stock')->default(0);
            $t->unsignedInteger('min_stock')->default(3);
            $t->string('difficulty')->nullable();
            $t->string('sunlight')->nullable();
            $t->string('water_needs')->nullable();
            $t->unsignedInteger('harvest_days')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('label')->nullable();
            $t->string('recipient');
            $t->string('phone');
            $t->text('address');
            $t->string('city')->nullable();
            $t->string('postal_code')->nullable();
            $t->boolean('is_default')->default(false);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->string('order_number')->unique();
            $t->decimal('subtotal', 12, 2);
            $t->decimal('shipping_cost', 12, 2)->default(0);
            $t->decimal('total', 12, 2);
            $t->string('status')->default('pending_payment');
            $t->string('payment_status')->default('pending');
            $t->string('shipping_name');
            $t->string('shipping_phone');
            $t->text('shipping_address');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name');
            $t->decimal('price', 12, 2);
            $t->unsignedInteger('quantity');
            $t->decimal('subtotal', 12, 2);
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('gateway')->default('midtrans');
            $t->string('gateway_transaction_id')->nullable()->index();
            $t->string('payment_type')->default('qris');
            $t->text('qr_url')->nullable();
            $t->decimal('gross_amount', 12, 2);
            $t->string('status')->default('pending');
            $t->timestamp('expires_at')->nullable();
            $t->json('raw_response')->nullable();
            $t->timestamps();
        });

        Schema::create('payment_webhooks', function (Blueprint $t) {
            $t->id();
            $t->string('gateway');
            $t->string('event_key')->unique();
            $t->json('payload');
            $t->timestamp('processed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('shipments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->string('courier')->nullable();
            $t->string('tracking_number')->nullable();
            $t->string('status')->default('processing');
            $t->timestamps();
        });

        Schema::create('order_receipts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('photo')->nullable();
            $t->text('notes')->nullable();
            $t->timestamp('received_at')->nullable();
            $t->timestamps();
        });

        Schema::create('refunds', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained();
            $t->decimal('amount', 12, 2);
            $t->string('status')->default('requested');
            $t->text('reason')->nullable();
            $t->timestamps();
        });

        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });

        Schema::create('product_reviews', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->foreignId('product_id')->constrained();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('rating');
            $t->text('review')->nullable();
            $t->boolean('is_visible')->default(true);
            $t->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('contact')->nullable();
            $t->string('phone')->nullable();
            $t->text('address')->nullable();
            $t->timestamps();
        });

        Schema::create('inventory_movements', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained();
            $t->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type');
            $t->unsignedInteger('quantity');
            $t->string('reference')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('starter_kits', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('description')->nullable();
            $t->decimal('price', 12, 2);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('starter_kit_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('starter_kit_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity')->default(1);
            $t->timestamps();
        });

        Schema::create('custom_kits', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name')->nullable();
            $t->decimal('total', 12, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('custom_kit_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('custom_kit_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('quantity')->default(1);
            $t->decimal('unit_price', 12, 2);
            $t->timestamps();
        });

        Schema::create('plants', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->string('type')->nullable();
            $t->string('difficulty')->nullable();
            $t->string('sunlight')->nullable();
            $t->string('water_needs')->nullable();
            $t->unsignedInteger('harvest_days')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('plant_care_guides', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plant_id')->constrained()->cascadeOnDelete();
            $t->string('activity');
            $t->text('instructions')->nullable();
            $t->string('frequency')->nullable();
            $t->timestamps();
        });

        Schema::create('plant_growth_stages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('plant_id')->constrained()->cascadeOnDelete();
            $t->string('stage');
            $t->unsignedInteger('day_from')->default(0);
            $t->unsignedInteger('day_to')->nullable();
            $t->text('description')->nullable();
            $t->timestamps();
        });

        Schema::create('user_gardens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name')->default('Kebun Saya');
            $t->timestamps();
        });

        Schema::create('user_garden_plants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('garden_id')->nullable()
                ->constrained('user_gardens')->nullOnDelete();
            $t->foreignId('plant_id')->constrained();
            $t->date('planted_at')->nullable();
            $t->string('location')->nullable();
            $t->string('status')->default('growing');
            $t->unsignedInteger('quantity')->default(1);
            $t->timestamps();
        });

        Schema::create('care_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_garden_plant_id')->constrained()->cascadeOnDelete();
            $t->string('activity');
            $t->date('due_date');
            $t->boolean('is_done')->default(false);
            $t->timestamps();
        });

        Schema::create('care_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_garden_plant_id')->constrained()->cascadeOnDelete();
            $t->string('activity');
            $t->text('notes')->nullable();
            $t->timestamp('performed_at')->nullable();
            $t->timestamps();
        });

        Schema::create('plant_journals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_garden_plant_id')->constrained()->cascadeOnDelete();
            $t->date('entry_date');
            $t->text('notes')->nullable();
            $t->string('photo')->nullable();
            $t->timestamps();
        });

        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('excerpt')->nullable();
            $t->longText('body');
            $t->string('image')->nullable();
            $t->boolean('is_published')->default(false);
            $t->timestamp('published_at')->nullable();
            $t->timestamps();
        });

        Schema::create('article_categories', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->timestamps();
        });

        Schema::create('store_settings', function (Blueprint $t) {
            $t->id();
            $t->string('key')->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });

        Schema::create('admin_activity_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('action');
            $t->text('description')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach ([
            'admin_activity_logs',
            'store_settings',
            'article_categories',
            'articles',
            'plant_journals',
            'care_logs',
            'care_schedules',
            'user_garden_plants',
            'user_gardens',
            'plant_growth_stages',
            'plant_care_guides',
            'plants',
            'custom_kit_items',
            'custom_kits',
            'starter_kit_items',
            'starter_kits',
            'inventory_movements',
            'suppliers',
            'product_reviews',
            'wishlists',
            'refunds',
            'order_receipts',
            'shipments',
            'payment_webhooks',
            'payments',
            'order_items',
            'orders',
            'addresses',
            'products',
            'categories',
            'users',
        ] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
