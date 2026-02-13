@props([
    'post',
    'showStatus' => false,
    'adminActions' => false,
])

<div class="bg-white rounded-xl shadow-sm border overflow-hidden">

    <!-- Header -->
    <div class="px-4 py-3 border-b">
        <p class="font-semibold text-gray-800">
            {{ $post->user->name }}
        </p>
        <p class="text-xs text-gray-500">
            {{ $post->created_at->diffForHumans() }}
        </p>
    </div>

    <!-- Content -->
    <div class="px-4 py-3">
        <p class="text-gray-800 whitespace-pre-line">
            {{ $post->content }}
        </p>
    </div>

    <!-- Media (Facebook-style grid) -->
    @if ($post->media->count())
        @php
            $media = $post->media;
            $count = $media->count();
        @endphp

        <div class="grid gap-1 {{ $count === 1 ? 'grid-cols-1' : 'grid-cols-2' }}">
            @foreach ($media->take(4) as $index => $m)
                <div class="relative">
                    @if ($m->media_type === 'image')
                        <img
                            src="{{ asset('storage/' . $m->file_path) }}"
                            class="w-full h-64 object-cover"
                        >
                    @else
                        <video controls class="w-full h-64 object-cover">
                            <source src="{{ asset('storage/' . $m->file_path) }}">
                        </video>
                    @endif

                    @if ($index === 3 && $count > 4)
                        <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                            <span class="text-white text-3xl font-bold">
                                +{{ $count - 4 }}
                            </span>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <!-- Footer -->
    <div class="px-4 py-2 border-t text-xs text-gray-500 flex justify-between items-center">
        <span>{{ $post->media->count() }} media</span>

        @if ($showStatus)
            <span>Status: {{ ucfirst($post->status) }}</span>
        @endif
    </div>

    <!-- Admin Actions -->
    @if ($adminActions && $post->status === 'pending')
        <div class="px-4 py-3 border-t flex gap-2">
            <form method="POST" action="{{ route('admin.posts.approve', $post) }}">
                @csrf
                <button class="px-3 py-1 bg-green-600 text-white rounded">
                    Approve
                </button>
            </form>

            <form method="POST" action="{{ route('admin.posts.disapprove', $post) }}">
                @csrf
                <button class="px-3 py-1 bg-red-600 text-white rounded">
                    Disapprove
                </button>
            </form>
        </div>
    @endif

    @if ($adminActions && $post->status === 'approved')
        <div class="px-4 py-3 border-t flex gap-2">
            <form method="POST" action="{{ route('admin.posts.disapprove', $post) }}">
                @csrf
                <button class="px-3 py-1 bg-red-600 text-white rounded">
                    Disapprove
                </button>
            </form>
        </div>
    @endif

</div>
