<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryCategory extends Model
{
    protected $fillable = ['slug', 'title', 'sort_order'];

    public function files()
    {
        return $this->hasMany(\App\Models\LibraryFile::class, 'category_id');
    }
}
