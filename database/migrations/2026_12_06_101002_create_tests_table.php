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
       Schema::create('tests', function (Blueprint $table) {
    $table->id();
    $table->string('slug', 64)->unique();
    $table->string('title', 190);
    $table->text('description')->nullable();
    $table->enum('mode', ['leveled', 'flat'])->default('flat');
    $table->boolean('is_active')->default(true);
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tests');
    }
};
