
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {

            if (!Schema::hasColumn('stores', 'reviewed_at')) {

                $table->timestamp('reviewed_at')
                    ->nullable();

            }

            if (!Schema::hasColumn('stores', 'reviewed_by')) {

                $table->foreignId('reviewed_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();

            }

            if (!Schema::hasColumn('stores', 'rejection_reason')) {

                $table->text('rejection_reason')
                    ->nullable();

            }

        });
    }

    public function down(): void
    {
        // Tidak menghapus kolom secara otomatis
        // karena mungkin sudah tersedia sebelum migration ini.
    }
};
