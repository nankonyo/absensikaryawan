<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->helpdesk();
        $this->payroll();
        $this->resource();
        $this->approval();
    }

    public function down(): void
    {
        foreach ([
            'erp_approval_workflows', 'erp_approval_delegations',
            'erp_resource_utilizations', 'erp_resource_capacities',
            'erp_resource_allocations', 'erp_timesheet_approvals',
            'erp_payroll_transfers', 'erp_payslips', 'erp_expense_claims',
            'erp_overtime_requests', 'erp_payroll_salaries',
            'erp_support_teams', 'erp_sla_policies', 'erp_kb_articles', 'erp_ticket_visits',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function helpdesk(): void
    {
        if (! Schema::hasTable('erp_ticket_visits')) {
            Schema::create('erp_ticket_visits', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('ticket_ref', 120)->nullable();
                $table->date('visit_date')->nullable();
                $table->string('location', 150)->nullable();
                $table->string('technician', 150)->nullable();
                $table->string('status', 40)->default('scheduled');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_kb_articles')) {
            Schema::create('erp_kb_articles', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('category', 80)->nullable();
                $table->text('problem')->nullable();
                $table->longText('solution')->nullable();
                $table->string('tags', 255)->nullable();
                $table->boolean('is_published')->default(false);
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_sla_policies')) {
            Schema::create('erp_sla_policies', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('client_name', 150)->nullable();
                $table->string('priority', 40)->default('medium');
                $table->unsignedInteger('response_hours')->nullable();
                $table->unsignedInteger('resolution_hours')->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_support_teams')) {
            Schema::create('erp_support_teams', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('role', 100)->nullable();
                $table->string('email', 150)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function payroll(): void
    {
        if (! Schema::hasTable('erp_payroll_salaries')) {
            Schema::create('erp_payroll_salaries', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('period', 40)->nullable();
                $table->string('employee_name', 150)->nullable();
                $table->string('employee_id', 80)->nullable();
                $table->decimal('base_salary', 16, 2)->nullable();
                $table->decimal('allowances', 16, 2)->nullable();
                $table->decimal('deductions', 16, 2)->nullable();
                $table->decimal('net_salary', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_overtime_requests')) {
            Schema::create('erp_overtime_requests', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->date('overtime_date')->nullable();
                $table->decimal('hours', 8, 2)->nullable();
                $table->text('reason')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_expense_claims')) {
            Schema::create('erp_expense_claims', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->date('claim_date')->nullable();
                $table->string('claim_type', 80)->nullable();
                $table->decimal('amount', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_payslips')) {
            Schema::create('erp_payslips', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('period', 40)->nullable();
                $table->string('employee_name', 150)->nullable();
                $table->decimal('net_salary', 16, 2)->nullable();
                $table->date('generated_at')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_payroll_transfers')) {
            Schema::create('erp_payroll_transfers', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('period', 40)->nullable();
                $table->string('bank_account', 120)->nullable();
                $table->decimal('total_amount', 16, 2)->nullable();
                $table->date('transfer_date')->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function resource(): void
    {
        if (! Schema::hasTable('erp_timesheet_approvals')) {
            Schema::create('erp_timesheet_approvals', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->string('period', 40)->nullable();
                $table->decimal('total_hours', 8, 2)->nullable();
                $table->string('status', 40)->default('submitted');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_resource_allocations')) {
            Schema::create('erp_resource_allocations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->string('project_name', 150)->nullable();
                $table->string('role', 100)->nullable();
                $table->unsignedTinyInteger('allocation_percent')->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status', 40)->default('planned');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_resource_capacities')) {
            Schema::create('erp_resource_capacities', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->string('period', 40)->nullable();
                $table->decimal('available_hours', 8, 2)->nullable();
                $table->decimal('allocated_hours', 8, 2)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_resource_utilizations')) {
            Schema::create('erp_resource_utilizations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->string('period', 40)->nullable();
                $table->decimal('billable_hours', 8, 2)->nullable();
                $table->decimal('non_billable_hours', 8, 2)->nullable();
                $table->decimal('utilization_percent', 5, 2)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function approval(): void
    {
        if (! Schema::hasTable('erp_approval_delegations')) {
            Schema::create('erp_approval_delegations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('from_user', 150)->nullable();
                $table->string('to_user', 150)->nullable();
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_approval_workflows')) {
            Schema::create('erp_approval_workflows', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('name');
                $table->string('entity_type', 120)->nullable();
                $table->string('module', 80)->nullable();
                $table->string('approver_role', 80)->nullable();
                $table->decimal('min_amount', 16, 2)->nullable();
                $table->decimal('max_amount', 16, 2)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }
};
