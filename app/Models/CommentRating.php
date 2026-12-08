<?php


// app/Models/CommentRating.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentRating extends Model
{
    public $timestamps = true;
    public $incrementing = false;
    protected $primaryKey = 'comment_id';
    protected $fillable = ['comment_id', 'admin_id', 'rating'];
}
