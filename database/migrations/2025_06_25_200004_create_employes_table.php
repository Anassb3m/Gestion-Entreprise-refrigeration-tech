<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('fonction')->nullable();
            $table->decimal('salaire', 15, 2)->nullable();
            $table->decimal('salaire_jour', 15, 2)->nullable();
            $table->string('voiture')->nullable();
            $table->string('gazoil')->nullable();
            $table->string('ropa')->nullable();
            $table->decimal('charge_directe', 15, 2)->nullable();
            $table->decimal('total', 15, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
    public function down(): void {
        Schema::dropIfExists('employes');
    }
};
