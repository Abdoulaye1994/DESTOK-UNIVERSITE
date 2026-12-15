<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('salles', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // A300, B12
            $table->string('nom');
            $table->enum('type', ['Amphi', 'TD', 'TP', 'Labo', 'Info', 'Conférence']);
            $table->integer('capacite');
            $table->foreignId('entite_id')->nullable()->constrained('entites')->nullOnDelete();
            $table->string('batiment');
            $table->integer('etage')->default(0);
            $table->string('gps')->nullable();
            $table->enum('statut', ['libre', 'reservee', 'occupee', 'maintenance'])->default('libre');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('salles'); }
};
