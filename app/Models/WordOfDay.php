<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WordOfDay extends Model
{
    protected $table = 'words_of_day';

    // В таблице words_of_day есть только created_at
    const UPDATED_AT = null;

    protected $fillable = [
        'word',
        'part_of_speech',
        'definition',
        'example',
        'source',
        'api_date',
        'raw_payload',
    ];

    protected $casts = [
        'api_date'    => 'date',
        'raw_payload' => 'array',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class, 'word_id');
    }
}
