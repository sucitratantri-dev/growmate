
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {

            $table->string('ktp_path')->nullable();

            $table->timestamp('ktp_consent_at')->nullable();

            $table->timestamp('ktp_verified_at')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {

            $table->dropColumn([
                'ktp_path',
                'ktp_consent_at',
                'ktp_verified_at',
            ]);

        });
    }
};
