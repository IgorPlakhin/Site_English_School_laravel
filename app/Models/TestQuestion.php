<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestQuestion extends Model
{
    protected $fillable = ['test_id', 'level_id', 'type', 'body', 'sort_order'];

  public function options()
{
    return $this->hasMany(TestOption::class, 'question_id')->orderBy('sort_order');
}

}
