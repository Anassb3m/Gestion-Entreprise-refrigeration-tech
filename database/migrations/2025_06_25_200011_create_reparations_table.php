<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('reparations', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->string('operation')->nullable();
            $table->string('technicien')->nullable();
            $table->decimal('debit', 15, 2)->nullable();
            $table->decimal('credit', 15, 2)->nullable();
            $table->unsignedBigInteger('employe_id');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('reparations');
    }
};
