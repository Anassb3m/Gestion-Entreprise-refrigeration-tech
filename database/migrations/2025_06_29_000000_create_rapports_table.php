<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rapports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->date('date')->nullable();
            $table->string('description')->nullable();
            $table->unsignedBigInteger('employe_id')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->time('end_time')->nullable();
            $table->string('reason')->nullable();
            $table->json('components')->nullable();
            $table->text('work_report')->nullable();
            $table->text('materials')->nullable();
            $table->text('recommendations')->nullable();
            $table->string('photo')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('employes')->onDelete('cascade');
            $table->foreign('employe_id')->references('id')->on('employes')->onDelete('cascade');
        });
        Schema::create('rapport_technician', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rapport_id');
            $table->unsignedBigInteger('technician_id');
            $table->foreign('rapport_id')->references('id')->on('rapports')->onDelete('cascade');
            $table->foreign('technician_id')->references('id')->on('employes')->onDelete('cascade');
        });
    }
    public function down(): void {
        Schema::dropIfExists('rapport_technician');
        Schema::dropIfExists('rapports');
    }
};
