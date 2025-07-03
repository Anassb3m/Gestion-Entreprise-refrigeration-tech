<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('factures', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique(); // auto-generated
            $table->date('date');
            $table->string('nom_client');
            $table->string('adresse_client');
            $table->string('ice_client');
            $table->decimal('total', 15, 2);
            $table->unsignedBigInteger('trimestre_id');
            $table->timestamps();
            $table->softDeletes(); // <-- Add this line for soft deletes
            $table->foreign('trimestre_id')->references('id')->on('trimestres')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('factures');
    }
};
