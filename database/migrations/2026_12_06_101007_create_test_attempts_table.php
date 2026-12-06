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
       Schema::create('test_attempts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('test_id')->constrained('tests');
    $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
    $table->unsignedInteger('correct_answers')->default(0);
    $table->unsignedInteger('incorrect_answers')->default(0);
    $table->unsignedInteger('total_questions')->default(0);
    $table->decimal('score_percent', 5, 2)->default(0);
    $table->string('final_level', 64)->nullable();
    $table->timestamp('started_at')->useCurrent();
    $table->timestamp('finished_at')->nullable();
    $table->index(['user_id', 'started_at']);
    $table->index(['test_id', 'started_at']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_attempts');
    }
};
