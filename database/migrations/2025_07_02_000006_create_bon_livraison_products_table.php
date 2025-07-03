<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('bon_livraison_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bon_livraison_id');
            $table->string('reference');
            $table->string('designation');
            $table->string('unite');
            $table->integer('quantite');
            $table->decimal('prix_unitaire', 15, 2);
            $table->timestamps();
            $table->foreign('bon_livraison_id')->references('id')->on('bon_livraisons')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('bon_livraison_products');
    }
};
