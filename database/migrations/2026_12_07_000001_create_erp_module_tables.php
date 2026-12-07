<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->assets();
        $this->deliveryOrders();
        $this->letters();
        $this->purchaseOrders();
        $this->invoices();
        $this->clients();
        $this->contracts();
        $this->tickets();
        $this->payroll();
        $this->timesheets();
        $this->approvals();
    }

    public function down(): void
    {
        foreach ([
            'erp_approval_requests', 'erp_timesheets', 'erp_payroll_periods',
            'erp_tickets', 'erp_contracts', 'erp_clients', 'erp_invoices',
            'erp_purchase_orders', 'erp_letters', 'erp_delivery_orders', 'erp_assets',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function assets(): void
    {
        if (Schema::hasTable('erp_assets')) {
            return;
        }

        Schema::create('erp_assets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('asset');
            $table->string('name');
            $table->string('category', 60)->nullable();
            $table->string('brand', 100)->nullable();
            $table->string('model', 100)->nullable();
            $table->string('serial_number', 100)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('condition', 40)->default('good');
            $table->string('status', 40)->default('draft');
            $table->string('assigned_to', 150)->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_price', 16, 2)->nullable();
            $table->date('warranty_end')->nullable();
            $table->date('last_maintenance_at')->nullable();
            $table->date('next_maintenance_at')->nullable();
            $table->string('license_key', 255)->nullable();
            $table->date('license_expires_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function deliveryOrders(): void
    {
        if (Schema::hasTable('erp_delivery_orders')) {
            return;
        }

        Schema::create('erp_delivery_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('delivery_order');
            $table->string('destination', 150)->nullable();
            $table->string('recipient_name', 150)->nullable();
            $table->string('recipient_phone', 40)->nullable();
            $table->string('courier', 120)->nullable();
            $table->string('tracking_number', 120)->nullable();
            $table->date('ship_date')->nullable();
            $table->date('estimated_arrival')->nullable();
            $table->date('received_at')->nullable();
            $table->string('received_by', 150)->nullable();
            $table->string('project_name', 150)->nullable();
            $table->string('item_description', 255)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function letters(): void
    {
        if (Schema::hasTable('erp_letters')) {
            return;
        }

        Schema::create('erp_letters', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('outgoing');
            $table->string('letter_number', 120)->nullable();
            $table->string('subject');
            $table->string('sender', 150)->nullable();
            $table->string('recipient', 150)->nullable();
            $table->date('letter_date')->nullable();
            $table->string('classification', 80)->nullable();
            $table->text('disposition')->nullable();
            $table->longText('body')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function purchaseOrders(): void
    {
        if (Schema::hasTable('erp_purchase_orders')) {
            return;
        }

        Schema::create('erp_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('request');
            $table->string('title');
            $table->string('vendor_name', 150)->nullable();
            $table->string('vendor_contact', 150)->nullable();
            $table->string('project_name', 150)->nullable();
            $table->string('item_description', 255)->nullable();
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 40)->nullable();
            $table->decimal('unit_price', 16, 2)->nullable();
            $table->decimal('total_amount', 16, 2)->nullable();
            $table->date('order_date')->nullable();
            $table->date('expected_date')->nullable();
            $table->date('received_date')->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function invoices(): void
    {
        if (Schema::hasTable('erp_invoices')) {
            return;
        }

        Schema::create('erp_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('invoice');
            $table->string('title');
            $table->string('invoice_number', 120)->nullable();
            $table->string('client_name', 150)->nullable();
            $table->string('project_name', 150)->nullable();
            $table->date('invoice_date')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('subtotal', 16, 2)->nullable();
            $table->decimal('tax', 16, 2)->nullable();
            $table->decimal('retention', 16, 2)->nullable();
            $table->decimal('total', 16, 2)->nullable();
            $table->decimal('paid_amount', 16, 2)->nullable();
            $table->string('payment_method', 60)->nullable();
            $table->string('reference_number', 120)->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function clients(): void
    {
        if (Schema::hasTable('erp_clients')) {
            return;
        }

        Schema::create('erp_clients', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('client');
            $table->string('name');
            $table->string('client_type', 80)->nullable();
            $table->string('contact_person', 150)->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->string('province', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('source', 80)->nullable();
            $table->string('stage', 80)->nullable();
            $table->decimal('estimated_value', 16, 2)->nullable();
            $table->unsignedTinyInteger('probability')->nullable();
            $table->date('expected_close_date')->nullable();
            $table->string('owner', 150)->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function contracts(): void
    {
        if (Schema::hasTable('erp_contracts')) {
            return;
        }

        Schema::create('erp_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('contract');
            $table->string('title');
            $table->string('client_name', 150)->nullable();
            $table->string('contract_number', 120)->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('contract_value', 16, 2)->nullable();
            $table->decimal('retention_rate', 5, 2)->nullable();
            $table->string('milestone_name', 150)->nullable();
            $table->decimal('milestone_amount', 16, 2)->nullable();
            $table->string('guarantee_number', 120)->nullable();
            $table->date('guarantee_expires_at')->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function tickets(): void
    {
        if (Schema::hasTable('erp_tickets')) {
            return;
        }

        Schema::create('erp_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('ticket');
            $table->string('subject');
            $table->string('client_name', 150)->nullable();
            $table->string('project_name', 150)->nullable();
            $table->string('category', 80)->nullable();
            $table->string('priority', 40)->default('medium');
            $table->string('status', 40)->default('draft');
            $table->string('reporter', 150)->nullable();
            $table->string('assignee', 150)->nullable();
            $table->date('sla_due')->nullable();
            $table->date('visit_date')->nullable();
            $table->string('visit_location', 150)->nullable();
            $table->text('description')->nullable();
            $table->text('resolution')->nullable();
            $table->boolean('is_published')->default(false);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function payroll(): void
    {
        if (Schema::hasTable('erp_payroll_periods')) {
            return;
        }

        Schema::create('erp_payroll_periods', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('period');
            $table->string('title');
            $table->string('period', 40)->nullable();
            $table->string('employee_name', 150)->nullable();
            $table->string('employee_id', 80)->nullable();
            $table->decimal('base_salary', 16, 2)->nullable();
            $table->decimal('gross_salary', 16, 2)->nullable();
            $table->decimal('deductions', 16, 2)->nullable();
            $table->decimal('net_salary', 16, 2)->nullable();
            $table->date('claim_date')->nullable();
            $table->string('claim_type', 80)->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function timesheets(): void
    {
        if (Schema::hasTable('erp_timesheets')) {
            return;
        }

        Schema::create('erp_timesheets', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('timesheet');
            $table->string('title');
            $table->string('employee_name', 150)->nullable();
            $table->string('project_name', 150)->nullable();
            $table->string('role', 100)->nullable();
            $table->date('entry_date')->nullable();
            $table->date('period_start')->nullable();
            $table->date('period_end')->nullable();
            $table->decimal('hours', 8, 2)->nullable();
            $table->boolean('billable')->default(false);
            $table->unsignedTinyInteger('allocation_percent')->nullable();
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }

    private function approvals(): void
    {
        if (Schema::hasTable('erp_approval_requests')) {
            return;
        }

        Schema::create('erp_approval_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code', 60)->unique();
            $table->string('kind', 40)->default('inbox');
            $table->string('title');
            $table->string('entity_type', 120)->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->string('module', 80)->nullable();
            $table->string('requester', 150)->nullable();
            $table->string('approver', 150)->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->string('decision', 40)->default('pending');
            $table->string('status', 40)->default('draft');
            $table->text('notes')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['kind', 'status']);
        });
    }
};
