<?php
class CommentRating extends Model
{
    protected $primaryKey = 'comment_id';
    public $incrementing = false;

    protected $fillable = ['comment_id', 'admin_id', 'rating'];
}
