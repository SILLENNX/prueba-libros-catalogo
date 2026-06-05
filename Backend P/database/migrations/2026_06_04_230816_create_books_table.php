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
    Schema::create('books', function (Blueprint $table) {
        $table->id();
        $table->string('name', 150); // El nombre del libro
        $table->text('summary')->nullable();
        $table->decimal('price', 6, 2);
        $table->string('state', 3)->default('ACT');
        $table->string('image', 500)->nullable();

        $table->foreignId('gen_id')->nullable()->constrained('generes')->onDelete('set null');
        $table->foreignId('usr_id')->nullable()->constrained('users')->onDelete('set null');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
