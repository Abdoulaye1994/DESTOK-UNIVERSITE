<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('generations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('entite_id')->nullable()->constrained('entites')->nullOnDelete();
            $table->enum('statut', ['en_attente', 'en_cours', 'termine', 'echoue', 'annule'])->default('en_attente');
            $table->string('periode'); // "2026-W42"
            $table->integer('progress')->default(0); // 0-100
            $table->integer('creneaux_crees')->default(0);
            $table->integer('conflits_detectes')->default(0);
            $table->integer('taux_occupation')->default(0); // %
            $table->json('parametres'); // {contraintes, plages, groupes_exclus}
            $table->json('logs')->nullable(); // Lignes de log défilant
            $table->text('erreur')->nullable();
            $table->timestamp('debut_le')->nullable();
            $table->timestamp('fin_le')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('generations'); }
};