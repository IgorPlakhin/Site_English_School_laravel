<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Test extends Model
{
    protected $fillable = ['slug', 'title', 'description', 'mode', 'is_active'];

    public function levels()
    {
        return $this->hasMany(TestLevel::class)->orderBy('sort_order');
    }

    public function questions()
    {
        return $this->hasMany(TestQuestion::class)->orderBy('sort_order');
    }
}
