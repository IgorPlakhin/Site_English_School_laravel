<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WordOfDay extends Model
{
    public $timestamps = false;

    protected $table = 'words_of_day';

    protected $fillable = [
        'word', 'part_of_speech', 'definition', 'example',
        'source', 'api_date', 'raw_payload',
    ];

    protected $casts = [
        'api_date'   => 'date',
        'raw_payload' => 'array',
    ];
}
