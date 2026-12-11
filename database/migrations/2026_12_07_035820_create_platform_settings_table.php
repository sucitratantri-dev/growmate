
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {

            $table->id();

            // KOMISI PLATFORM

            $table->decimal('commission_rate', 5, 2)
                ->default(5.00);

            // SELLER BARU

            $table->unsignedInteger('first_warning_days')
                ->default(7);

            $table->unsignedInteger('final_warning_days')
                ->default(14);

            $table->unsignedInteger('no_product_limit_days')
                ->default(30);

            // SELLER TIDAK AKTIF

            $table->unsignedInteger('inactivity_warning_days')
                ->default(60);

            $table->unsignedInteger('inactivity_limit_days')
                ->default(90);

            $table->boolean('auto_deactivate')
                ->default(false);

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });

        // PENGATURAN AWAL GROWMATE

        DB::table('platform_settings')->insert([
            'id' => 1,
            'commission_rate' => 5.00,
            'first_warning_days' => 7,
            'final_warning_days' => 14,
            'no_product_limit_days' => 30,
            'inactivity_warning_days' => 60,
            'inactivity_limit_days' => 90,
            'auto_deactivate' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // RIWAYAT PERUBAHAN PENGATURAN

        Schema::create('platform_setting_histories', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->json('old_values');
            $table->json('new_values');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_setting_histories');

        Schema::dropIfExists('platform_settings');
    }
};
