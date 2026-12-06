<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestAttempt extends Model
{
    public $timestamps = false; // в таблице нет created_at/updated_at
   protected $fillable = [
        'test_id', 'user_id', 'correct_answers', 'incorrect_answers',
        'total_questions', 'score_percent', 'final_level', 'started_at', 'finished_at',
    ];
    protected $casts = [
        'started_at'  => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function test()
    {
        return $this->belongsTo(Test::class);
    }
}
