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
    Schema::create('generes', function (Blueprint $table) {
        $table->id(); // Crea el id
        $table->string('name', 30); // ¡Asegúrate de que esta línea esté escrita exactamente así!
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('generes');
    }
};
