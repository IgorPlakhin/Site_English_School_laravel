<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestOption extends Model
{
    protected $fillable = ['question_id', 'body', 'is_correct', 'sort_order'];

    protected $casts = ['is_correct' => 'boolean'];
    
    public function question()
{
    return $this->belongsTo(TestQuestion::class, 'question_id');
}

}
