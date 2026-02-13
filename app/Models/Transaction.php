<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'post_id',
        'comment_id',
        'owner_id',
        'offerer_id',
        'status',
        'proof_path',
        'proof_note',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    public function offer()
    {
        return $this->belongsTo(Comment::class, 'comment_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function offerer()
    {
        return $this->belongsTo(User::class, 'offerer_id');
    }
}
