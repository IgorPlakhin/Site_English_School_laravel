<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\CommentRating;
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'email',
        'password',
        'password_hash',
        'display_name',
        'role_id',
        'is_active',
    ];

    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    public function getAuthPassword(): string
    {
        return $this->password_hash;
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function rating()
    {
        return $this->hasOne(CommentRating::class, 'admin_id');
    }
    public function getNameAttribute()
{
    return $this->attributes['display_name'];
}

}
