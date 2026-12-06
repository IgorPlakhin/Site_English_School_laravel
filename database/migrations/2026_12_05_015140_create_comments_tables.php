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
    Schema::create('comments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('word_id');
        $table->unsignedBigInteger('user_id');
        $table->text('body');
        $table->boolean('is_deleted')->default(false);
        $table->timestamps();

        $table->foreign('word_id')->references('id')->on('words_of_day')->cascadeOnDelete();
        $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        $table->index(['word_id', 'created_at'], 'idx_comments_word');
        $table->index('user_id', 'idx_comments_user');
    });

    Schema::create('comment_ratings', function (Blueprint $table) {
        $table->unsignedBigInteger('comment_id')->primary();
        $table->unsignedBigInteger('admin_id');
        $table->unsignedTinyInteger('rating'); // 1–5
        $table->timestamps();

        $table->foreign('comment_id')->references('id')->on('comments')->cascadeOnDelete();
        $table->foreign('admin_id')->references('id')->on('users');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments_tables');
    }
};
