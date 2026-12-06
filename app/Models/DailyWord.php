<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyWord extends Model
{
    public $timestamps = false;

    protected $table = 'daily_word';

    protected $fillable = ['day', 'word_id'];

    protected $casts = ['day' => 'date'];

    public function word()
    {
        return $this->belongsTo(WordOfDay::class);
    }
}
