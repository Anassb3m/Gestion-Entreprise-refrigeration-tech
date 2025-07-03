<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cheques', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id')->nullable();
            $table->string('banque')->nullable();
            $table->string('numero');
            $table->date('date');
            $table->string('description')->nullable();
            $table->string('facture')->nullable();
            $table->string('beneficiere')->nullable();
            $table->decimal('montant_debit', 15, 2)->nullable();
            $table->decimal('montant_credite', 15, 2)->nullable();
            $table->date('encaisse_le')->nullable();
            $table->boolean('regle')->default(false);
            $table->string('status')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('cheques');
    }
};
