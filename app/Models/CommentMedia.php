<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentMedia extends Model
{
    protected $fillable = [
        'comment_id',
        'file_path',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class);
    }
}
