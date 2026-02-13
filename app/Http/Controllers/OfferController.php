<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Transaction;


class OfferController extends Controller
{
    public function store(Request $request, Post $post)
    {
        // Stop offers if post closed or already in transaction
        if ($post->status === 'archived' || $post->transaction) {
            return back()->withErrors(['offer' => 'Offers are closed for this post.']);
        }

        $request->validate([
            'content' => 'required|string|max:500',
            'image'   => 'nullable|image|max:5120', // 5MB
        ]);

        // ✅ CREATE the comment FIRST and store it in $comment
        $comment = Comment::create([
            'post_id'     => $post->id,
            'user_id'     => auth()->id(),
            'content'     => $request->content,
            'is_selected' => 0,
        ]);

        // ✅ Then attach image (if any)
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('offers', 'public');

            // This assumes you created comment_media table + relationship Comment::media()
            $comment->media()->create([
                'file_path' => $path,
            ]);
        }

        return back()->with('success', 'Offer submitted.');
    }

   public function accept(Comment $comment)
{
    $post = $comment->post;

    // only owner can accept
    abort_unless(auth()->id() === $post->user_id, 403);

    // prevent double transaction
    if ($post->transaction) {
        return back()->withErrors(['offer' => 'Transaction already exists.']);
    }

    // mark this offer selected
    $comment->update(['is_selected' => 1]);

    // ✅ create transaction WITH owner_id
    Transaction::create([
        'post_id'    => $post->id,
        'comment_id' => $comment->id,
        'owner_id'   => $post->user_id,      // ✅ REQUIRED
        'offerer_id' => $comment->user_id,   // ✅ REQUIRED
        'status'     => 'in_progress',
    ]);

    return back()->with('success', 'Offer accepted. Transaction started.');
}

    public function decline(Comment $comment)
    {
        abort_unless(auth()->id() === $comment->post->user_id, 403);

        $comment->delete();

        return back()->with('success', 'Offer declined.');
    }
}
