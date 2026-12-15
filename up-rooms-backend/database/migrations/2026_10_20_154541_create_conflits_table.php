<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('conflits', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->unique(); // C-2847
            $table->enum('type', ['double_reservation', 'capacite', 'enseignant', 'equipement', 'pause']);
            $table->enum('severite', ['critique', 'souple']);
            $table->text('description');
            $table->foreignId('salle_id')->nullable()->constrained('salles')->nullOnDelete();
            $table->foreignId('planning_id_1')->nullable()->constrained('plannings')->nullOnDelete();
            $table->foreignId('planning_id_2')->nullable()->constrained('plannings')->nullOnDelete();
            $table->enum('statut', ['ouvert', 'resolu', 'ignore'])->default('ouvert');
            $table->foreignId('resolu_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolu_le')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('conflits'); }
};