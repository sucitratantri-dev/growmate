
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('account_status')
                ->default('active')
                ->index();

            $table->text('suspension_reason')
                ->nullable();

            $table->timestamp('suspended_at')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            $table->dropColumn([
                'account_status',
                'suspension_reason',
                'suspended_at',
            ]);

        });
    }
};
