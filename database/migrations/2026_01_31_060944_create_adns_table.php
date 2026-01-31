<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('adns', function (Blueprint $table) {
            // EL ID
            $table->id();

            // La secuencia de ADN
            $table->text('sequence');

            // ¿es mutado?
            $table->boolean('hasMutation')->default(false);

            // fechas de registro
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations (Undo).
     */
    public function down(): void
    {
        Schema::dropIfExists('adns');
    }
};
