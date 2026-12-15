<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete();
            $table->boolean('is_user')->default(false); // true = user, false = IA
            $table->text('contenu');
            $table->json('suggestions')->nullable(); // Cartes Amphi 300/200/100
            $table->json('metadata')->nullable(); // {tokens, model, latency}
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('messages'); }
};
