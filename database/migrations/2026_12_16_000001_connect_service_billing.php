<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_parts', function (Blueprint $t) {
            $t->id();
            $t->foreignId('organization_id')->constrained();
            $t->foreignId('work_order_id')->constrained();
            $t->foreignId('article_id')->constrained();
            $t->foreignId('user_id')->constrained();
            $t->string('designation');
            $t->string('unite');
            $t->string('reference');
            $t->integer('quantite');
            $t->bigInteger('unit_cents');
            $t->timestamps();
            $t->unique(['work_order_id', 'article_id']);
        });
        Schema::table('work_orders', function (Blueprint $t) {
            $t->bigInteger('labor_cents')->nullable();
            $t->string('billing_ice')->nullable();
        });
        Schema::table('factures', fn (Blueprint $t) => $t->unsignedBigInteger('work_order_id')->nullable()->unique());
        Schema::table('encaissement_clients', fn (Blueprint $t) => $t->unsignedBigInteger('facture_id')->nullable()->index());
        Schema::table('rapports', fn (Blueprint $t) => $t->string('acknowledged_by')->nullable());
    }

    public function down(): void
    {
        Schema::table('rapports', fn (Blueprint $t) => $t->dropColumn('acknowledged_by'));
        Schema::table('encaissement_clients', function (Blueprint $t) {
            $t->dropIndex(['facture_id']);
            $t->dropColumn('facture_id');
        });
        Schema::table('factures', function (Blueprint $t) {
            $t->dropUnique(['work_order_id']);
            $t->dropColumn('work_order_id');
        });
        Schema::table('work_orders', fn (Blueprint $t) => $t->dropColumn(['labor_cents', 'billing_ice']));
        Schema::dropIfExists('job_parts');
    }
};
