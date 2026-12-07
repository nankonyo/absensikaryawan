<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->finance();
        $this->crm();
        $this->contracts();
    }

    public function down(): void
    {
        foreach ([
            'erp_contract_obligations', 'erp_contract_guarantees', 'erp_contract_addendums',
            'erp_crm_targets', 'erp_crm_quotations', 'erp_crm_activities',
            'erp_crm_opportunities', 'erp_crm_leads',
            'erp_tax_records', 'erp_reimbursements', 'erp_expenses',
            'erp_cash_transactions', 'erp_finance_payments',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function finance(): void
    {
        if (! Schema::hasTable('erp_finance_payments')) {
            Schema::create('erp_finance_payments', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('invoice_ref', 120)->nullable();
                $table->date('payment_date')->nullable();
                $table->decimal('amount', 16, 2)->nullable();
                $table->string('method', 40)->default('transfer');
                $table->string('reference_number', 120)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_cash_transactions')) {
            Schema::create('erp_cash_transactions', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->date('transaction_date')->nullable();
                $table->string('type', 20)->default('in');
                $table->decimal('amount', 16, 2)->nullable();
                $table->string('category', 80)->nullable();
                $table->string('bank_account', 120)->nullable();
                $table->string('reference_number', 120)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_expenses')) {
            Schema::create('erp_expenses', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('project_name', 150)->nullable();
                $table->string('category', 80)->nullable();
                $table->date('expense_date')->nullable();
                $table->decimal('amount', 16, 2)->nullable();
                $table->string('payee', 150)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_reimbursements')) {
            Schema::create('erp_reimbursements', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('employee_name', 150)->nullable();
                $table->date('expense_date')->nullable();
                $table->string('category', 80)->nullable();
                $table->decimal('amount', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_tax_records')) {
            Schema::create('erp_tax_records', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('invoice_ref', 120)->nullable();
                $table->string('tax_type', 40)->default('ppn');
                $table->decimal('taxable_amount', 16, 2)->nullable();
                $table->decimal('tax_amount', 16, 2)->nullable();
                $table->string('period', 40)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function crm(): void
    {
        if (! Schema::hasTable('erp_crm_leads')) {
            Schema::create('erp_crm_leads', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('client_name', 150)->nullable();
                $table->string('source', 80)->nullable();
                $table->string('contact_person', 150)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('email', 150)->nullable();
                $table->decimal('estimated_value', 16, 2)->nullable();
                $table->string('status', 40)->default('new');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_crm_opportunities')) {
            Schema::create('erp_crm_opportunities', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('client_name', 150)->nullable();
                $table->string('stage', 80)->default('prospecting');
                $table->decimal('estimated_value', 16, 2)->nullable();
                $table->unsignedTinyInteger('probability')->nullable();
                $table->date('expected_close_date')->nullable();
                $table->string('owner', 150)->nullable();
                $table->string('status', 40)->default('open');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_crm_activities')) {
            Schema::create('erp_crm_activities', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('activity_type', 40)->default('meeting');
                $table->string('client_name', 150)->nullable();
                $table->date('scheduled_at')->nullable();
                $table->text('outcome')->nullable();
                $table->string('owner', 150)->nullable();
                $table->string('status', 40)->default('planned');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_crm_quotations')) {
            Schema::create('erp_crm_quotations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('client_name', 150)->nullable();
                $table->string('quotation_number', 120)->nullable();
                $table->date('quotation_date')->nullable();
                $table->date('valid_until')->nullable();
                $table->decimal('total_amount', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_crm_targets')) {
            Schema::create('erp_crm_targets', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('owner', 150)->nullable();
                $table->string('period', 40)->nullable();
                $table->decimal('target_amount', 16, 2)->nullable();
                $table->decimal('achieved_amount', 16, 2)->nullable();
                $table->string('status', 40)->default('active');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    private function contracts(): void
    {
        if (! Schema::hasTable('erp_contract_addendums')) {
            Schema::create('erp_contract_addendums', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('contract_ref', 120)->nullable();
                $table->string('addendum_number', 120)->nullable();
                $table->date('addendum_date')->nullable();
                $table->decimal('value_change', 16, 2)->nullable();
                $table->string('status', 40)->default('draft');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('erp_contract_guarantees')) {
            Schema::create('erp_contract_guarantees', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('contract_ref', 120)->nullable();
                $table->string('guarantee_number', 120)->nullable();
                $table->string('issuer_bank', 150)->nullable();
                $table->decimal('amount', 16, 2)->nullable();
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

        if (! Schema::hasTable('erp_contract_obligations')) {
            Schema::create('erp_contract_obligations', function (Blueprint $table) {
                $table->id();
                $table->string('code', 60)->unique();
                $table->string('title');
                $table->string('contract_ref', 120)->nullable();
                $table->date('due_date')->nullable();
                $table->string('responsible', 150)->nullable();
                $table->string('status', 40)->default('pending');
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (Schema::hasTable('erp_contract_milestones')) {
            Schema::table('erp_contract_milestones', function (Blueprint $table) {
                if (! Schema::hasColumn('erp_contract_milestones', 'code')) {
                    $table->string('code', 60)->nullable()->unique();
                }
                if (! Schema::hasColumn('erp_contract_milestones', 'contract_ref')) {
                    $table->string('contract_ref', 120)->nullable();
                }
                if (! Schema::hasColumn('erp_contract_milestones', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
                if (! Schema::hasColumn('erp_contract_milestones', 'updated_by')) {
                    $table->unsignedBigInteger('updated_by')->nullable();
                }
            });
        }
    }
};
