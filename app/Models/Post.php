<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\PostMedia;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'content',
        'status',
        'edited_at',
    ];

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    // A post belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // A post can have many media files
    public function media()
    {
        return $this->hasMany(PostMedia::class);
    }

    public function offers()
    {
        return $this->hasMany(Comment::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

}
