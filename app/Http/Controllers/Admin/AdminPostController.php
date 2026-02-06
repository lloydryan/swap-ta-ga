<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;

class AdminPostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.posts.managepost', compact('posts'));
    }

    public function approve(Post $post)
    {
        $post->update(['status' => 'approved']);

        return back()->with('success', 'Post approved.');
    }

    public function reject(Post $post)
    {
        $post->update(['status' => 'rejected']);

        return back()->with('success', 'Post rejected.');
    }
}
