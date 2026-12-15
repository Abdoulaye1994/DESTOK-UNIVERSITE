<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // SOC101
            $table->string('matiere');
            $table->enum('type', ['CM', 'TD', 'TP']);
            $table->integer('volume_horaire'); // heures/semaine
            $table->integer('ects')->default(6);
            $table->enum('semestre', ['S1', 'S2']);
            $table->foreignId('entite_id')->constrained('entites')->cascadeOnDelete();
            $table->foreignId('groupe_id')->nullable()->constrained('groupes')->nullOnDelete();
            $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat']);
            $table->string('enseignant')->nullable();
            $table->string('co_enseignant')->nullable();
            $table->text('objectifs')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('cours'); }
};