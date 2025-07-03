<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tache_plannings', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('client')->nullable();
            $table->string('lieu')->nullable();
            $table->string('technicien')->nullable();
            $table->string('tache')->nullable();
            $table->string('statut')->nullable();
            $table->unsignedBigInteger('employe_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('tache_plannings');
    }
};
