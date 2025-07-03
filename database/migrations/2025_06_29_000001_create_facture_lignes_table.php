<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('facture_lignes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('facture_id');
            $table->string('designation');
            $table->string('unite')->nullable();
            $table->integer('quantite')->nullable();
            $table->decimal('prix_unitaire', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();
            $table->timestamps();
            $table->foreign('facture_id')->references('id')->on('factures')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('facture_lignes');
    }
};
