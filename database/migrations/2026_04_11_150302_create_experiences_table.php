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
    Schema::create('experiences', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Contoh: "UKMP Binary" atau "Universitas Jember"
        $table->string('organization');
        $table->string('period'); // Contoh: "2026 - Sekarang"
        $table->text('description');
        $table->string('type'); // Untuk bedakan: 'work' atau 'education'
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('experiences');
    }
};
