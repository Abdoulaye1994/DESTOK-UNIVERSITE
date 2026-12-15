<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('entites', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique(); // FLASH, FDSP, etc.
            $table->string('nom');
            $table->string('couleur', 7); // #0B6E4F
            $table->enum('type', ['faculte', 'institut', 'ecoleDoctorale']);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('entites'); }
};