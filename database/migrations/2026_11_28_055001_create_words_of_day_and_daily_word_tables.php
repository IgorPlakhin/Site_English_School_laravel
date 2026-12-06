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
        $table->unsignedInteger('id', true)->primary();
        $table->string('word', 128);
        $table->string('part_of_speech', 64)->nullable();
        $table->text('definition')->nullable();
        $table->text('example')->nullable();
        $table->string('source', 32)->default('wordnik');
        $table->date('api_date');
        $table->json('raw_payload')->nullable();
        $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));

        $table->unique(['word', 'api_date'], 'uq_word_date');
        $table->index('api_date', 'idx_wod_date');
    });

    Schema::create('daily_word', function (Blueprint $table) {
        $table->date('day')->primary();
        $table->unsignedInteger('word_id');
        $table->foreign('word_id', 'fk_daily_word')->references('id')->on('words_of_day');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('words_of_day_and_daily_word_tables');
    }
};
