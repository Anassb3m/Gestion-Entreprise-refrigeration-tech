<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const DOCUMENTS = ['factures', 'devis', 'bon_commandes', 'bon_livraisons'];

    public function up(): void
    {
        Schema::table('organizations', fn (Blueprint $t) => $t->json('billing_profile')->nullable());
        foreach (self::DOCUMENTS as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->json('issuer')->nullable();
                $t->unsignedSmallInteger('tax_bp')->default(0);
                $t->unsignedSmallInteger('discount_bp')->default(0);
            });
        }
        Schema::table('work_orders', fn (Blueprint $t) => $t->unsignedSmallInteger('tax_bp')->default(0));
        Schema::table('factures', function (Blueprint $t) {
            $t->string('stage')->default('issued');
            $t->string('correction_reason')->nullable();
            $t->unsignedBigInteger('original_id')->nullable()->unique();
            $t->timestamp('corrected_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('factures', function (Blueprint $t) {
            $t->dropUnique(['original_id']);
            $t->dropColumn(['stage', 'original_id', 'correction_reason', 'corrected_at']);
        });
        Schema::table('work_orders', fn (Blueprint $t) => $t->dropColumn('tax_bp'));
        foreach (self::DOCUMENTS as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropColumn(['issuer', 'tax_bp', 'discount_bp']));
        }
        Schema::table('organizations', fn (Blueprint $t) => $t->dropColumn('billing_profile'));
    }
};
