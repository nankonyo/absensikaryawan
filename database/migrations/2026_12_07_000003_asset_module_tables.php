<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('erp_asset_categories')) {
            Schema::create('erp_asset_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type', 40)->default('hardware');
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('erp_asset_locations')) {
            Schema::create('erp_asset_locations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type', 40)->default('office');
                $table->text('address')->nullable();
                $table->string('city', 100)->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('erp_asset_mutations')) {
            Schema::create('erp_asset_mutations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->foreignId('asset_id')->nullable()->constrained('erp_assets')->nullOnDelete();
                $table->string('asset_name', 150)->nullable();
                $table->string('from_location', 150)->nullable();
                $table->string('to_location', 150)->nullable();
                $table->string('from_user', 150)->nullable();
                $table->string('to_user', 150)->nullable();
                $table->date('mutation_date')->nullable();
                $table->string('document_number', 120)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('reason')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_asset_maintenances')) {
            Schema::create('erp_asset_maintenances', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->foreignId('asset_id')->nullable()->constrained('erp_assets')->nullOnDelete();
                $table->string('asset_name', 150)->nullable();
                $table->string('type', 40)->default('preventive');
                $table->date('scheduled_at')->nullable();
                $table->date('performed_at')->nullable();
                $table->string('vendor', 150)->nullable();
                $table->decimal('cost', 16, 2)->nullable();
                $table->text('description')->nullable();
                $table->text('result')->nullable();
                $table->date('next_schedule_at')->nullable();
                $table->string('status', 40)->default('scheduled');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_software_licenses')) {
            Schema::create('erp_software_licenses', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('vendor', 150)->nullable();
                $table->string('license_key', 255)->nullable();
                $table->unsignedInteger('seats_total')->nullable();
                $table->unsignedInteger('seats_used')->nullable();
                $table->date('valid_from')->nullable();
                $table->date('valid_until')->nullable();
                $table->string('assigned_to', 150)->nullable();
                $table->decimal('cost', 16, 2)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_asset_opnames')) {
            Schema::create('erp_asset_opnames', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('period', 40)->nullable();
                $table->string('location', 150)->nullable();
                $table->string('status', 40)->default('draft');
                $table->date('started_at')->nullable();
                $table->date('closed_at')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_asset_opname_items')) {
            Schema::create('erp_asset_opname_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('opname_id')->constrained('erp_asset_opnames')->cascadeOnDelete();
                $table->foreignId('asset_id')->nullable()->constrained('erp_assets')->nullOnDelete();
                $table->string('asset_name', 150)->nullable();
                $table->string('expected_location', 150)->nullable();
                $table->string('found_location', 150)->nullable();
                $table->string('condition', 40)->nullable();
                $table->string('result', 40)->default('match');
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('erp_asset_disposals')) {
            Schema::create('erp_asset_disposals', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->foreignId('asset_id')->nullable()->constrained('erp_assets')->nullOnDelete();
                $table->string('asset_name', 150)->nullable();
                $table->date('disposal_date')->nullable();
                $table->string('method', 40)->default('write_off');
                $table->decimal('sale_value', 16, 2)->nullable();
                $table->text('reason')->nullable();
                $table->string('document_number', 120)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'erp_asset_disposals', 'erp_asset_opname_items', 'erp_asset_opnames',
            'erp_software_licenses', 'erp_asset_maintenances', 'erp_asset_mutations',
            'erp_asset_locations', 'erp_asset_categories',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
