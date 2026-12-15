<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('groupes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique(); // FLASH-L1-A
            $table->string('nom');
            $table->foreignId('entite_id')->constrained('entites')->cascadeOnDelete();
            $table->enum('niveau', ['L1', 'L2', 'L3', 'M1', 'M2', 'Doctorat']);
            $table->string('filiere');
            $table->integer('effectif');
            $table->string('responsable')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('groupes'); }
};
