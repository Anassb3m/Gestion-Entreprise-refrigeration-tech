<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('encaissement_clients', function (Blueprint $table) {
            $table->id();
            $table->string('categorie_tier')->nullable();
            $table->string('numero_cheque')->nullable();
            $table->date('date')->nullable();
            $table->string('description')->nullable();
            $table->string('facture_associee')->nullable();
            $table->decimal('montant_debit', 15, 2)->nullable();
            $table->decimal('montant', 15, 2)->nullable();
            $table->string('encaisse_par')->nullable();
            $table->boolean('regle')->default(false);
            $table->unsignedBigInteger('client_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('encaissement_clients');
    }
};
