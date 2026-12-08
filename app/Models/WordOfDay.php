<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/WordOfDay.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class WordOfDay extends Model
{
    protected $table = 'words_of_day';

    protected $fillable = ['word', 'definition', 'example', 'date', 'author_id'];
    protected $casts = ['date' => 'date'];

    public function comments() { return $this->hasMany(Comment::class, 'word_id'); }
}
