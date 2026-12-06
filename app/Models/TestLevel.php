<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestLevel extends Model
{
     public $timestamps = false; // в
    protected $fillable = ['test_id', 'code', 'title', 'sort_order'];

    public function questions()
    {
        return $this->hasMany(TestQuestion::class)->orderBy('sort_order');
    }
}
