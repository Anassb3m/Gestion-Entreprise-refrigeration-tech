<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gazoils', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('numero')->nullable();
            $table->decimal('montant', 15, 2)->nullable();
            $table->string('technicien')->nullable();
            $table->string('deplacement')->nullable();
            $table->string('vehicule')->nullable();
            $table->integer('kilometre')->nullable();
            $table->string('remarque')->nullable();
            $table->unsignedBigInteger('employe_id');
            $table->integer('quantite')->nullable();
            $table->decimal('prix', 10, 2)->nullable();
            $table->string('type')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('gazoils');
    }
};
