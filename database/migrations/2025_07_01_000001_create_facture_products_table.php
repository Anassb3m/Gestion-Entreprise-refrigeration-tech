<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('facture_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facture_id');
            $table->string('reference');
            $table->string('designation');
            $table->string('unite');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 15, 2);
            $table->timestamps();
            $table->foreign('facture_id')->references('id')->on('factures')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('facture_products');
    }
};
