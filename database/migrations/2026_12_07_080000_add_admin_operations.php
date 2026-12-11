<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('stores', 'operational_since')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->timestamp('operational_since')->nullable();
            });
        }

        if (!Schema::hasColumn('stores', 'inactivity_warning_at')) {
            Schema::table('stores', function (Blueprint $table) {
                $table->timestamp('inactivity_warning_at')->nullable();
            });
        }

        // The initial Growmate migration already creates this table.
        // Keep existing logs and the original description column.
        if (!Schema::hasTable('admin_activity_logs')) {
            Schema::create('admin_activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('action');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasColumn('admin_activity_logs', 'store_id')) {
            Schema::table('admin_activity_logs', function (Blueprint $table) {
                $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete();
            });
        }

        if (!Schema::hasColumn('admin_activity_logs', 'reason')) {
            Schema::table('admin_activity_logs', function (Blueprint $table) {
                $table->text('reason')->nullable();
            });
        }

        if (!Schema::hasColumn('admin_activity_logs', 'metadata')) {
            Schema::table('admin_activity_logs', function (Blueprint $table) {
                $table->json('metadata')->nullable();
            });
        }

        if (!Schema::hasIndex('admin_activity_logs', ['action'])) {
            Schema::table('admin_activity_logs', function (Blueprint $table) {
                $table->index('action');
            });
        }
    }

    public function down(): void
    {
        // This repair adopts pre-existing columns and audit records.
        // Automatic rollback could destroy data from earlier migrations.
        throw new \RuntimeException('Migration perbaikan ini tidak dapat di-rollback otomatis. Gunakan backup database atau migration koreksi baru.');
    }
};
