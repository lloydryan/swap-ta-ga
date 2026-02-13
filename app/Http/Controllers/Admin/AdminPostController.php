<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;

class AdminPostController extends Controller
{
    public function index()
    {
        // Default to pending posts
        return redirect()->route('admin.posts.pending');
    }

    public function pending()
    {
        $posts = Post::with('user')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.posts.managepost', compact('posts'));
    }

    public function approved()
    {
        $posts = Post::with('user')
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.posts.managepost', compact('posts'));
    }

    public function rejected()
    {
        $posts = Post::with('user')
            ->where('status', 'rejected')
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

    public function disapprove(Post $post)
    {
        $post->update(['status' => 'rejected']);

        return back()->with('success', 'Post disapproved.');
    }
}
