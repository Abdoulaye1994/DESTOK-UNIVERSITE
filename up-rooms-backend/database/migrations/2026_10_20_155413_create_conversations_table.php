<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('titre'); // "Salle jeudi 10h FASEG L2"
            $table->integer('suggestions_count')->default(0);
            $table->integer('conflits_count')->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('conversations'); }
};