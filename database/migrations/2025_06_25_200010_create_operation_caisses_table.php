<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('operation_caisses', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('description')->nullable();
            $table->string('type')->nullable();
            $table->decimal('montant', 15, 2)->nullable();
            $table->string('mode_paiement')->nullable();
            $table->string('categorie')->nullable();
            $table->string('responsable')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void {
        Schema::dropIfExists('operation_caisses');
    }
};
