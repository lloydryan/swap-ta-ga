<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;

class AdminDashboardController extends Controller
{
   public function index()
    {
        // For now: show all posts so admin can manage them
        $posts = Post::latest()->with('user')->get();

        return view('admin.dashboard', compact('posts'));
    }
}
