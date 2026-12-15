<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('equipements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salle_id')->constrained('salles')->cascadeOnDelete();
            $table->string('nom'); // Projecteur, Clim, etc.
            $table->enum('etat', ['bon', 'usage', 'maintenance', 'hs'])->default('bon');
            $table->date('derniere_maintenance')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('equipements'); }
};