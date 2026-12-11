
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {

            $table->string('operational_status')
                ->default('active')
                ->index();

            $table->timestamp('first_product_uploaded_at')
                ->nullable();

            $table->timestamp('last_activity_at')
                ->nullable();

            $table->timestamp('first_warning_at')
                ->nullable();

            $table->timestamp('final_warning_at')
                ->nullable();

            $table->timestamp('deactivated_at')
                ->nullable();

            $table->text('deactivation_reason')
                ->nullable();

            $table->string('deactivation_type')
                ->nullable();

            $table->timestamp('reactivation_requested_at')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {

            $table->dropColumn([
                'operational_status',
                'first_product_uploaded_at',
                'last_activity_at',
                'first_warning_at',
                'final_warning_at',
                'deactivated_at',
                'deactivation_reason',
                'deactivation_type',
                'reactivation_requested_at',
            ]);

        });
    }
};
