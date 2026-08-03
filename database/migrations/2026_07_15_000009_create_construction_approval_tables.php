<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['permission_id', 'role_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('phone');
            $table->boolean('is_active')->default(true)->after('avatar_path');
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code')->unique();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email')->nullable()->index();
            $table->string('phone', 30)->nullable();
            $table->string('gst_number')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('active')->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_number')->unique();
            $table->string('project_name');
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_engineer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('site_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('site_address');
            $table->string('location')->nullable()->index();
            $table->decimal('estimated_cost', 15, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('expected_end_date')->nullable();
            $table->string('priority')->default('medium')->index();
            $table->text('description')->nullable();
            $table->string('status')->default('draft')->index();
            $table->string('current_stage')->default('site_engineer')->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['customer_id', 'status']);
        });

        Schema::create('project_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_engineer_id')->constrained('users')->cascadeOnDelete();
            $table->string('site_location');
            $table->decimal('estimated_cost', 15, 2)->default(0);
            $table->longText('material_requirements')->nullable();
            $table->text('remarks')->nullable();
            $table->string('status')->default('draft')->index();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('project_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_request_id')->constrained()->cascadeOnDelete();
            $table->string('material');
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 40);
            $table->date('required_date')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('project_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('stage')->index();
            $table->string('status')->index();
            $table->foreignId('action_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->decimal('budget', 15, 2)->default(0);
            $table->decimal('advance_amount', 15, 2)->default(0);
            $table->string('expense_head');
            $table->text('remarks')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code')->unique();
            $table->string('company_name');
            $table->string('contact_person');
            $table->string('email')->nullable()->index();
            $table->string('phone', 30)->nullable();
            $table->string('gst_number')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('active')->index();
            $table->timestamps();
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('status')->default('pending')->index();
            $table->decimal('sub_total', 15, 2)->default(0);
            $table->decimal('tax_total', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->date('order_date')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->string('item_name');
            $table->decimal('quantity', 12, 2);
            $table->decimal('rate', 15, 2);
            $table->decimal('tax', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('goods_received_notes', function (Blueprint $table) {
            $table->id();
            $table->string('grn_number')->unique();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('received_date');
            $table->decimal('received_quantity', 12, 2)->default(0);
            $table->decimal('accepted_quantity', 12, 2)->default(0);
            $table->decimal('rejected_quantity', 12, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('material_name');
            $table->decimal('stock_in', 12, 2)->default(0);
            $table->decimal('stock_out', 12, 2)->default(0);
            $table->decimal('balance', 12, 2)->default(0);
            $table->timestamps();
            $table->index(['project_id', 'material_name']);
        });

        Schema::create('daily_progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->date('report_date');
            $table->string('task');
            $table->unsignedTinyInteger('completed_percent')->default(0);
            $table->text('remarks')->nullable();
            $table->string('weather')->nullable();
            $table->unsignedInteger('labour_count')->default(0);
            $table->string('equipment_used')->nullable();
            $table->decimal('daily_expenses', 15, 2)->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['project_id', 'report_date', 'task']);
        });

        Schema::create('progress_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_progress_report_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_type')->default('photo');
            $table->timestamps();
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('daily_progress_report_id')->nullable()->constrained()->nullOnDelete();
            $table->string('expense_head');
            $table->decimal('amount', 15, 2);
            $table->date('expense_date');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->unsignedTinyInteger('progress_percent')->default(0);
            $table->date('target_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->string('status')->default('pending')->index();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('material_consumptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('material_name');
            $table->decimal('quantity', 12, 2);
            $table->string('unit', 40)->nullable();
            $table->date('consumption_date');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('project_completions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->decimal('final_cost', 15, 2)->default(0);
            $table->decimal('budget_used', 15, 2)->default(0);
            $table->decimal('cost_variance', 15, 2)->default(0);
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->unsignedInteger('total_duration')->default(0);
            $table->longText('project_summary')->nullable();
            $table->longText('vendor_summary')->nullable();
            $table->timestamps();
        });

        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete();
            $table->nullableMorphs('attachable');
            $table->string('category')->index();
            $table->string('original_name');
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event');
            $table->string('stage')->nullable();
            $table->text('remarks')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
            $table->index(['project_id', 'event']);
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('project_completions');
        Schema::dropIfExists('material_consumptions');
        Schema::dropIfExists('milestones');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('progress_photos');
        Schema::dropIfExists('daily_progress_reports');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('goods_received_notes');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('project_approvals');
        Schema::dropIfExists('project_materials');
        Schema::dropIfExists('project_requests');
        Schema::dropIfExists('projects');
        Schema::dropIfExists('customers');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'avatar_path', 'is_active']);
        });

        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
    }
};
