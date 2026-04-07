<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    // Show the create post form
    public function create()
    {
        return view('posts.create');
    }

    // Store the post
    public function store(Request $request)
    {
        // Normalize uploaded files into an array
        $mediaFiles = $request->file('media') ?? [];

        // If only one file, Laravel might not treat it as an array
        if ($request->hasFile('media') && !is_array($mediaFiles)) {
            $mediaFiles = [$mediaFiles];
        }

        // Validation
        $request->validate([
            'content' => 'required|string|max:1000',
            'media' => 'nullable',
            'media.*' => 'file|mimes:jpg,jpeg,png,mp4|max:10240', // 10MB max
        ]);

        // Create the post
        $post = Post::create([
            'user_id' => auth()->id(),
            'content' => $request->content,
            'status' => 'pending',
        ]);

        // Limit max 5 files
        if (count($mediaFiles) > 5) {
            return back()->withErrors(['media' => 'You can upload a maximum of 5 files.']);
        }

        // Store each file
        foreach ($mediaFiles as $file) {
            $path = $file->store('posts', 'public');

            $type = str_starts_with($file->getMimeType(), 'video') ? 'video' : 'image';

            PostMedia::create([
                'post_id' => $post->id,
                'file_path' => $path,
                'media_type' => $type, // matches your DB column
            ]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Post submitted for approval.');
    }

    public function feed()
    {
        $posts = Post::with(['user', 'media', 'offers.user', 'transaction'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        return view('posts.feed', compact('posts'));
    }

    public function myPosts()
    {
        $posts = Post::with(['user', 'media', 'offers.user', 'transaction'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('posts.my-posts', compact('posts'));
    }

    public function edit(Post $post)
    {
        $this->ensureOwner($post);

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $this->ensureOwner($post);

        $mediaFiles = $request->file('media') ?? [];

        if ($request->hasFile('media') && !is_array($mediaFiles)) {
            $mediaFiles = [$mediaFiles];
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'media' => 'nullable|array|max:5',
            'media.*' => 'image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $post->update([
            'content' => $validated['content'],
            'edited_at' => now(),
        ]);

        if (!empty($mediaFiles)) {
            $post->loadMissing('media');
            $oldPaths = $post->media->pluck('file_path')->filter()->all();

            if (!empty($oldPaths)) {
                Storage::disk('public')->delete($oldPaths);
            }

            $post->media()->delete();

            foreach ($mediaFiles as $file) {
                $path = $file->store('posts', 'public');

                PostMedia::create([
                    'post_id' => $post->id,
                    'file_path' => $path,
                    'media_type' => 'image',
                ]);
            }
        }

        return redirect()->route('posts.mine')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        $this->ensureOwner($post);

        $post->loadMissing('media');
        $paths = $post->media->pluck('file_path')->filter()->all();

        if (!empty($paths)) {
            Storage::disk('public')->delete($paths);
        }

        $post->delete();

        return redirect()->route('posts.mine')
            ->with('success', 'Post deleted successfully.');
    }

    private function ensureOwner(Post $post): void
    {
        abort_if($post->user_id !== auth()->id(), 403);
    }
}
