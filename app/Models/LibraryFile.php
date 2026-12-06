<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryFile extends Model
{
    protected $fillable = [
        'category_id', 'title', 'filename', 'rel_path',
        'size_bytes', 'mime_type', 'uploaded_by', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(LibraryCategory::class, 'category_id');
    }
}
