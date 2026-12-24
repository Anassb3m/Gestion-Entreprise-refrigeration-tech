<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rapports', function (Blueprint $table): void {
            $table->foreignId('work_order_id')
                ->nullable()
                ->after('client_id')
                ->constrained('work_orders')
                ->nullOnDelete();
            $table->foreignId('created_by_user_id')
                ->nullable()
                ->after('created_by')
                ->constrained('users')
                ->nullOnDelete();
            $table->index(['organization_id', 'work_order_id']);
        });
    }

    public function down(): void
    {
        Schema::table('rapports', function (Blueprint $table): void {
            $table->dropIndex(['organization_id', 'work_order_id']);
            $table->dropConstrainedForeignId('created_by_user_id');
            $table->dropConstrainedForeignId('work_order_id');
        });
    }
};
