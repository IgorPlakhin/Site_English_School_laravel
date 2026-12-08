<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['word_id', 'user_id', 'body', 'is_deleted'];

    protected $casts = ['is_deleted' => 'boolean'];

    public function word()  { return $this->belongsTo(WordOfDay::class, 'word_id'); }
    // public function user()  { return $this->belongsTo(User::class); }
    public function rating(){ return $this->hasOne(CommentRating::class, 'comment_id'); }

    public function user()
{
    return $this->belongsTo(User::class, 'user_id');
}

}
