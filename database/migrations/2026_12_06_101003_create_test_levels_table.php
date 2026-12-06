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
      Schema::create('test_levels', function (Blueprint $table) {
    $table->id();
    $table->foreignId('test_id')->constrained('tests')->cascadeOnDelete();
    $table->string('code', 16);
    $table->string('title', 64);
    $table->tinyInteger('sort_order')->default(0);
    $table->unique(['test_id', 'code']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_levels');
    }
};
