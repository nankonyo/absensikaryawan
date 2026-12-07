<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->deliveryOrderItems();
        $this->purchaseOrderItems();
        $this->invoiceItems();
        $this->contractMilestones();
        $this->ticketComments();
        $this->timesheetEntries();
        $this->approvalSteps();
    }

    public function down(): void
    {
        foreach ([
            'erp_approval_steps', 'erp_timesheet_entries', 'erp_ticket_comments',
            'erp_contract_milestones', 'erp_invoice_items', 'erp_purchase_order_items',
            'erp_delivery_order_items',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function deliveryOrderItems(): void
    {
        if (Schema::hasTable('erp_delivery_order_items')) {
            return;
        }

        Schema::create('erp_delivery_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delivery_order_id')->constrained('erp_delivery_orders')->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('qty')->default(1);
            $table->string('unit', 40)->nullable();
            $table->string('serial_number', 120)->nullable();
            $table->string('condition', 40)->default('good');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    private function purchaseOrderItems(): void
    {
        if (Schema::hasTable('erp_purchase_order_items')) {
            return;
        }

        Schema::create('erp_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained('erp_purchase_orders')->cascadeOnDelete();
            $table->string('item_name');
            $table->unsignedInteger('qty')->default(1);
            $table->string('unit', 40)->nullable();
            $table->decimal('unit_price', 16, 2)->nullable();
            $table->decimal('subtotal', 16, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    private function invoiceItems(): void
    {
        if (Schema::hasTable('erp_invoice_items')) {
            return;
        }

        Schema::create('erp_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invoice_id')->constrained('erp_invoices')->cascadeOnDelete();
            $table->string('description');
            $table->unsignedInteger('qty')->default(1);
            $table->decimal('unit_price', 16, 2)->nullable();
            $table->decimal('subtotal', 16, 2)->nullable();
            $table->timestamps();
        });
    }

    private function contractMilestones(): void
    {
        if (Schema::hasTable('erp_contract_milestones')) {
            return;
        }

        Schema::create('erp_contract_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('erp_contracts')->cascadeOnDelete();
            $table->string('name');
            $table->date('due_date')->nullable();
            $table->decimal('amount', 16, 2)->nullable();
            $table->string('status', 40)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    private function ticketComments(): void
    {
        if (Schema::hasTable('erp_ticket_comments')) {
            return;
        }

        Schema::create('erp_ticket_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained('erp_tickets')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('body');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();
        });
    }

    private function timesheetEntries(): void
    {
        if (Schema::hasTable('erp_timesheet_entries')) {
            return;
        }

        Schema::create('erp_timesheet_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timesheet_id')->constrained('erp_timesheets')->cascadeOnDelete();
            $table->date('entry_date')->nullable();
            $table->string('project_name', 150)->nullable();
            $table->string('task', 200)->nullable();
            $table->decimal('hours', 8, 2)->default(0);
            $table->boolean('billable')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    private function approvalSteps(): void
    {
        if (Schema::hasTable('erp_approval_steps')) {
            return;
        }

        Schema::create('erp_approval_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('approval_request_id')->constrained('erp_approval_requests')->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence')->default(1);
            $table->string('approver_role', 80)->nullable();
            $table->string('approver_name', 150)->nullable();
            $table->string('status', 40)->default('pending');
            $table->text('notes')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->foreignId('acted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['approval_request_id', 'sequence']);
        });
    }
};
