<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('mouvement_stocks', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type_operation', ['entree', 'sortie', 'retour', 'verification']);
            $table->unsignedBigInteger('article_id')->nullable();
            $table->string('responsable')->nullable();
            $table->integer('entree')->nullable();
            $table->integer('sortie')->nullable();
            $table->unsignedBigInteger('fournisseur_id');
            $table->unsignedBigInteger('client_id');
            $table->string('ville');
            $table->string('numero_rapport')->nullable();
            $table->decimal('prix_achat', 15, 2)->nullable();
            $table->decimal('prix_vente', 15, 2)->nullable();
            $table->timestamps();
            // Foreign keys
            $table->foreign('article_id')->references('id')->on('articles')->onDelete('set null');
            $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->onDelete('cascade');
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('mouvement_stocks');
    }
};
