<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('leaves') && ! Schema::hasColumn('leaves', 'verification_checklist')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->text('verification_checklist')->nullable();
            });
        }

        if (Schema::hasTable('attendances') && ! Schema::hasColumn('attendances', 'verification_checklist')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->text('verification_checklist')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('leaves') && Schema::hasColumn('leaves', 'verification_checklist')) {
            Schema::table('leaves', function (Blueprint $table) {
                $table->dropColumn('verification_checklist');
            });
        }

        if (Schema::hasTable('attendances') && Schema::hasColumn('attendances', 'verification_checklist')) {
            Schema::table('attendances', function (Blueprint $table) {
                $table->dropColumn('verification_checklist');
            });
        }
    }
};
