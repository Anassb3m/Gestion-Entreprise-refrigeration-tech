<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customer_sites', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organization_id')->index()->constrained()->restrictOnDelete();
            $table->foreignId('client_id')->constrained('clients')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('contact_name')->nullable();
            $table->string('phone', 40)->nullable();
            $table->text('access_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'client_id']);
        });

        Schema::create('equipment_assets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organization_id')->index()->constrained()->restrictOnDelete();
            $table->foreignId('customer_site_id')->constrained('customer_sites')->restrictOnDelete();
            $table->string('asset_type', 80);
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('refrigerant', 40)->nullable();
            $table->date('installed_at')->nullable();
            $table->string('status', 30)->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['organization_id', 'customer_site_id']);
        });

        Schema::create('work_orders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organization_id')->index()->constrained()->restrictOnDelete();
            $table->string('reference', 32);
            $table->foreignId('customer_site_id')->constrained('customer_sites')->restrictOnDelete();
            $table->foreignId('equipment_asset_id')->nullable()->constrained('equipment_assets')->nullOnDelete();
            $table->foreignId('assigned_employee_id')->nullable()->constrained('employes')->nullOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category', 30);
            $table->string('priority', 20)->default('normal');
            $table->string('status', 30)->default('new');
            $table->string('title', 160);
            $table->text('description')->nullable();
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['organization_id', 'reference'], 'work_orders_organization_reference_unique');
            $table->index(['organization_id', 'status', 'scheduled_at']);
        });

        Schema::create('work_order_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('organization_id')->index()->constrained()->restrictOnDelete();
            $table->foreignId('work_order_id')->constrained('work_orders')->restrictOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['organization_id', 'work_order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_events');
        Schema::dropIfExists('work_orders');
        Schema::dropIfExists('equipment_assets');
        Schema::dropIfExists('customer_sites');
    }
};
