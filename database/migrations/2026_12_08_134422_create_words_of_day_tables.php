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
        Schema::create('words_of_day', function (Blueprint $table) {
    $table->id();
    $table->string('word', 100);
    $table->text('definition')->nullable();
    $table->text('example')->nullable();
    $table->date('date')->unique();          // уникальность даты — основа «одно слово в день»
    $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();
});

Schema::create('comments', function (Blueprint $table) {
    $table->id();
    $table->foreignId('word_id')->constrained('words_of_day')->cascadeOnDelete();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->text('body');
    $table->timestamps();
    $table->index(['word_id', 'created_at']);
});

Schema::create('comment_ratings', function (Blueprint $table) {
    $table->unsignedBigInteger('comment_id')->primary();
    $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
    $table->unsignedTinyInteger('rating');
    $table->timestamps();

    $table->foreign('comment_id')->references('id')->on('comments')->cascadeOnDelete();
});

// потом:


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('words_of_day_tables');
    }
};
