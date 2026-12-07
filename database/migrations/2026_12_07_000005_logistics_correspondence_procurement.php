<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->logistics();
        $this->correspondence();
        $this->procurement();
    }

    public function down(): void
    {
        foreach ([
            'erp_vendor_evaluations', 'erp_vendors', 'erp_vendor_invoices', 'erp_goods_receipts',
            'erp_rfqs', 'erp_purchase_requests',
            'erp_letter_archives', 'erp_letter_templates', 'erp_letter_dispositions',
            'erp_regional_letters', 'erp_incoming_letters', 'erp_outgoing_letters',
            'erp_couriers', 'erp_shipment_trackings', 'erp_delivery_returns',
            'erp_bast_documents', 'erp_delivery_requests',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function logistics(): void
    {
        if (! Schema::hasTable('erp_delivery_requests')) {
            Schema::create('erp_delivery_requests', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('project_name', 150)->nullable();
                $table->string('destination', 150)->nullable();
                $table->string('requested_by', 150)->nullable();
                $table->date('needed_at')->nullable();
                $table->text('purpose')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_bast_documents')) {
            Schema::create('erp_bast_documents', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('client_name', 150)->nullable();
                $table->string('delivery_order_ref', 120)->nullable();
                $table->string('received_by', 150)->nullable();
                $table->string('received_position', 150)->nullable();
                $table->date('received_at')->nullable();
                $table->text('condition_notes')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_delivery_returns')) {
            Schema::create('erp_delivery_returns', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('delivery_order_ref', 120)->nullable();
                $table->date('return_date')->nullable();
                $table->date('received_at')->nullable();
                $table->text('reason')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_shipment_trackings')) {
            Schema::create('erp_shipment_trackings', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('tracking_number', 120)->nullable();
                $table->string('location', 150)->nullable();
                $table->date('occurred_at')->nullable();
                $table->text('description')->nullable();
                $table->string('status', 40)->default('in_transit');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_couriers')) {
            Schema::create('erp_couriers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('type', 40)->default('expedition');
                $table->string('phone', 40)->nullable();
                $table->string('tracking_url', 255)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function correspondence(): void
    {
        if (! Schema::hasTable('erp_outgoing_letters')) {
            Schema::create('erp_outgoing_letters', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('letter_number', 120)->nullable();
                $table->string('subject');
                $table->string('recipient', 150)->nullable();
                $table->string('recipient_organization', 150)->nullable();
                $table->date('letter_date')->nullable();
                $table->string('classification', 80)->nullable();
                $table->longText('body')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_incoming_letters')) {
            Schema::create('erp_incoming_letters', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('register_number', 120)->nullable();
                $table->string('letter_number', 120)->nullable();
                $table->string('subject');
                $table->string('sender', 150)->nullable();
                $table->date('letter_date')->nullable();
                $table->date('received_date')->nullable();
                $table->string('classification', 80)->nullable();
                $table->text('summary')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_regional_letters')) {
            Schema::create('erp_regional_letters', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('letter_number', 120)->nullable();
                $table->string('subject');
                $table->string('region', 120)->nullable();
                $table->string('opd_name', 150)->nullable();
                $table->date('letter_date')->nullable();
                $table->text('purpose')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_letter_dispositions')) {
            Schema::create('erp_letter_dispositions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('letter_reference', 120)->nullable();
                $table->string('from_user', 150)->nullable();
                $table->string('to_user', 150)->nullable();
                $table->date('due_date')->nullable();
                $table->text('instruction')->nullable();
                $table->string('status', 40)->default('pending');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_letter_templates')) {
            Schema::create('erp_letter_templates', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('classification', 80)->nullable();
                $table->string('subject_template', 255)->nullable();
                $table->longText('body_template')->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_letter_archives')) {
            Schema::create('erp_letter_archives', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('reference_number', 120)->nullable();
                $table->date('archive_date')->nullable();
                $table->date('retention_until')->nullable();
                $table->string('location', 150)->nullable();
                $table->string('status', 40)->default('archived');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function procurement(): void
    {
        if (! Schema::hasTable('erp_purchase_requests')) {
            Schema::create('erp_purchase_requests', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('project_name', 150)->nullable();
                $table->string('requested_by', 150)->nullable();
                $table->date('needed_at')->nullable();
                $table->text('purpose')->nullable();
                $table->decimal('total_estimate', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_rfqs')) {
            Schema::create('erp_rfqs', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('purchase_request_ref', 120)->nullable();
                $table->unsignedInteger('vendor_count')->nullable();
                $table->date('due_date')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_goods_receipts')) {
            Schema::create('erp_goods_receipts', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('purchase_order_ref', 120)->nullable();
                $table->date('received_date')->nullable();
                $table->string('received_by', 150)->nullable();
                $table->string('location', 150)->nullable();
                $table->string('condition', 40)->default('good');
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_vendor_invoices')) {
            Schema::create('erp_vendor_invoices', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('vendor_name', 150)->nullable();
                $table->string('invoice_number', 120)->nullable();
                $table->date('invoice_date')->nullable();
                $table->date('due_date')->nullable();
                $table->decimal('total_amount', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_vendors')) {
            Schema::create('erp_vendors', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('contact_person', 150)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('email', 150)->nullable();
                $table->text('address')->nullable();
                $table->string('npwp', 60)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_vendor_evaluations')) {
            Schema::create('erp_vendor_evaluations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('vendor_name', 150)->nullable();
                $table->date('evaluation_date')->nullable();
                $table->unsignedTinyInteger('quality_score')->nullable();
                $table->unsignedTinyInteger('delivery_score')->nullable();
                $table->unsignedTinyInteger('price_score')->nullable();
                $table->decimal('average_score', 5, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }
};
