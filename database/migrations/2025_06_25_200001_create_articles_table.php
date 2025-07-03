<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('reference');
            $table->string('designation');
            $table->string('unite');
            $table->decimal('prix_achat', 15, 2);
            $table->decimal('prix_vente', 15, 2);
            $table->integer('quantite')->default(0);
            $table->string('emplacement')->nullable();
            $table->unsignedBigInteger('fournisseur_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->onDelete('set null');
        });
    }
    public function down(): void {
        Schema::dropIfExists('articles');
    }
};
