<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE salles MODIFY COLUMN statut ENUM('libre', 'reservee', 'occupee', 'maintenance', 'conflit') NOT NULL DEFAULT 'libre'");

            return;
        }

        Schema::table('salles', function (Blueprint $table) {
            $table->string('statut')->default('libre')->change();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE salles MODIFY COLUMN statut ENUM('libre', 'reservee', 'occupee', 'maintenance') NOT NULL DEFAULT 'libre'");
        }
    }
};