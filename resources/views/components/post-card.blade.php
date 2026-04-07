@props([
    'post',
    'showStatus' => false,
    'adminActions' => false,
    'ownerActions' => false,
    'showOffers' => false,
])

@php
    $media = $post->media;
    $count = $media->count();
    $galleryItems = $media
        ->map(fn ($m) => [
            'type' => $m->media_type,
            'url' => asset('storage/' . $m->file_path),
        ])
        ->values()
        ->all();
@endphp

<div
    x-data="{
        isGalleryOpen: false,
        currentIndex: 0,
        textExpanded: false,
        items: {{ Js::from($galleryItems) }},
        openGallery(index) {
            this.currentIndex = index;
            this.isGalleryOpen = true;
            document.body.classList.add('overflow-hidden');
        },
        closeGallery() {
            this.isGalleryOpen = false;
            document.body.classList.remove('overflow-hidden');
        },
        nextItem() {
            if (!this.items.length) return;
            this.currentIndex = (this.currentIndex + 1) % this.items.length;
        },
        prevItem() {
            if (!this.items.length) return;
            this.currentIndex = (this.currentIndex - 1 + this.items.length) % this.items.length;
        }
    }"
    class="bg-white rounded-xl shadow-md border overflow-hidden"
>

    <!-- Header -->
    <div class="px-4 py-3 border-b flex items-start justify-between gap-3">
        <div>
            <p class="font-semibold text-gray-800">
                {{ $post->user->name }}
            </p>
            <p class="text-xs text-gray-500">
                {{ $post->created_at->diffForHumans() }}
            </p>
        </div>

        @if ($ownerActions && auth()->id() === $post->user_id)
            <details class="relative">
                <summary class="list-none cursor-pointer px-2 py-1 text-gray-600 hover:text-gray-800 select-none rounded">
                    ...
                </summary>
                <div class="absolute right-0 mt-1 w-28 bg-white border rounded-md shadow-md z-10 overflow-hidden">
                    <a
                        href="{{ route('posts.edit', $post) }}"
                        class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-100"
                    >
                        Edit
                    </a>

                    <form
                        method="POST"
                        action="{{ route('posts.destroy', $post) }}"
                        onsubmit="return confirm('Delete this post? This action cannot be undone.');"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full text-left px-3 py-2 text-sm text-white bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] hover:brightness-105">
                            Delete
                        </button>
                    </form>
                </div>
            </details>
        @endif
    </div>

    <!-- Content -->
    <div class="px-4 pt-0 pb-3">
        <div class="px-3 py-2 ">
            <p x-ref="postContent" :class="textExpanded ? '' : 'max-h-24 overflow-hidden'" class="text-gray-800 whitespace-pre-line">{{ ltrim($post->content) }}</p>
            <button
                type="button"
                x-cloak
                x-show="textExpanded || ($refs.postContent && $refs.postContent.scrollHeight > $refs.postContent.clientHeight)"
                @click="textExpanded = !textExpanded"
                class="mt-2 text-sm font-medium text-blue-600 hover:text-blue-700"
                x-text="textExpanded ? 'Hide' : 'See more..'"
            ></button>
        </div>
    </div>

    <!-- Media (Facebook-style grid) -->
    @if ($count)
        @if ($count === 1)
            <button type="button" class="block w-full" @click="openGallery(0)">
                @if ($media[0]->media_type === 'image')
                    <img
                        src="{{ asset('storage/' . $media[0]->file_path) }}"
                        class="w-full h-80 object-cover border border-black/10"
                    >
                @else
                    <video controls class="w-full h-80 object-cover">
                        <source src="{{ asset('storage/' . $media[0]->file_path) }}">
                    </video>
                @endif
            </button>
        @elseif ($count === 2)
            <div class="grid grid-cols-2 gap-1">
                @foreach ($media->take(2) as $index => $m)
                    <button type="button" class="block w-full" @click="openGallery({{ $index }})">
                        @if ($m->media_type === 'image')
                            <img
                                src="{{ asset('storage/' . $m->file_path) }}"
                                class="w-full h-64 object-cover border border-black/10"
                            >
                        @else
                            <video controls class="w-full h-64 object-cover">
                                <source src="{{ asset('storage/' . $m->file_path) }}">
                            </video>
                        @endif
                    </button>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-2 grid-rows-2 gap-1">
                <button type="button" class="block w-full row-span-2" @click="openGallery(0)">
                    @if ($media[0]->media_type === 'image')
                        <img
                            src="{{ asset('storage/' . $media[0]->file_path) }}"
                            class="w-full h-[32rem] object-cover border border-black/10"
                        >
                    @else
                        <video controls class="w-full h-[32rem] object-cover">
                            <source src="{{ asset('storage/' . $media[0]->file_path) }}">
                        </video>
                    @endif
                </button>

                <button type="button" class="block w-full" @click="openGallery(1)">
                    @if ($media[1]->media_type === 'image')
                        <img
                            src="{{ asset('storage/' . $media[1]->file_path) }}"
                            class="w-full h-[15.9rem] object-cover border border-black/10"
                        >
                    @else
                        <video controls class="w-full h-[15.9rem] object-cover">
                            <source src="{{ asset('storage/' . $media[1]->file_path) }}">
                        </video>
                    @endif
                </button>

                <button type="button" class="block w-full relative" @click="openGallery(2)">
                    @if ($media[2]->media_type === 'image')
                        <img
                            src="{{ asset('storage/' . $media[2]->file_path) }}"
                            class="w-full h-[15.9rem] object-cover border border-black/10"
                        >
                    @else
                        <video controls class="w-full h-[15.9rem] object-cover">
                            <source src="{{ asset('storage/' . $media[2]->file_path) }}">
                        </video>
                    @endif

                    @if ($count > 3)
                        <div class="absolute inset-0 bg-black/60 flex items-center justify-center">
                            <span class="text-white text-3xl font-bold">
                                +{{ $count - 3 }}
                            </span>
                        </div>
                    @endif
                </button>
            </div>
        @endif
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
                <button class="px-3 py-1 bg-gradient-to-r from-emerald-600 to-emerald-700 text-white rounded hover:brightness-105">
                    Approve
                </button>
            </form>

            <form method="POST" action="{{ route('admin.posts.disapprove', $post) }}">
                @csrf
                <button class="px-3 py-1 bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] text-white rounded hover:brightness-105">
                    Disapprove
                </button>
            </form>
        </div>
    @endif

    @if ($adminActions && $post->status === 'approved')
        <div class="px-4 py-3 border-t flex gap-2">
            <form method="POST" action="{{ route('admin.posts.disapprove', $post) }}">
                @csrf
                <button class="px-3 py-1 bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] text-white rounded hover:brightness-105">
                    Disapprove
                </button>
            </form>
        </div>
    @endif

    @if ($showOffers)
        <div class="border-t p-4">
            <x-post-offers :post="$post" :collapsed="true" />
        </div>
    @endif

    @if ($count)
        <div
            x-cloak
            x-show="isGalleryOpen"
            @keydown.escape.window="closeGallery()"
            @keydown.arrow-right.window="nextItem()"
            @keydown.arrow-left.window="prevItem()"
            class="fixed inset-0 z-50 bg-black/90"
        >
            <div class="mx-auto mt-5 h-[calc(100%-2.5rem)] w-[95vw] max-w-[1400px] overflow-hidden rounded-2xl border border-[var(--brand-border)] bg-white shadow-2xl flex flex-col lg:flex-row">
                <div class="relative w-full lg:w-[80vw] h-[55vh] lg:h-full flex items-center justify-center bg-black">
                    <div class="absolute top-4 left-4 z-10 flex items-center gap-2">
                        <button
                            type="button"
                            @click="closeGallery()"
                            class="text-white bg-black/50 hover:bg-black/70 rounded-full w-10 h-10 flex items-center justify-center"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                        <div class="text-white text-sm bg-black/50 px-3 py-1 rounded-full">
                            <span x-text="currentIndex + 1"></span>/<span x-text="items.length"></span>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="prevItem()"
                        class="absolute left-3 lg:left-5 z-10 text-white bg-black/50 hover:bg-black/70 rounded-full w-10 h-10 flex items-center justify-center"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.707 14.707a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414l4-4a1 1 0 111.414 1.414L9.414 10l3.293 3.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="w-full h-full flex items-center justify-center">
                        <template x-if="items[currentIndex] && items[currentIndex].type === 'image'">
                            <img
                                :src="items[currentIndex].url"
                                class="max-w-full max-h-full object-contain border border-black/10"
                                alt="Post image"
                            >
                        </template>

                        <template x-if="items[currentIndex] && items[currentIndex].type === 'video'">
                            <video controls autoplay class="max-w-full max-h-full object-contain">
                                <source :src="items[currentIndex].url">
                            </video>
                        </template>
                    </div>

                    <button
                        type="button"
                        @click="nextItem()"
                        class="absolute right-3 lg:right-5 z-10 text-white bg-black/50 hover:bg-black/70 rounded-full w-10 h-10 flex items-center justify-center"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 111.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>

                <aside class="w-full lg:w-[20vw] h-[45vh] lg:h-full border-l border-[var(--brand-border)] bg-white overflow-y-auto">
                    <div class="px-4 py-3 border-b border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)]">
                        <p class="text-lg font-bold text-[var(--brand-900)]">{{ $post->user->name }}'s post</p>
                        <p class="text-xs text-[var(--brand-700)] mt-1">{{ $post->created_at->diffForHumans() }}</p>
                        <p class="mt-2 text-sm text-[var(--brand-800)] whitespace-pre-line">{{ ltrim($post->content) }}</p>
                    </div>

                    <div class="p-4">
                        <x-post-offers :post="$post" embedded :collapsed="false" />
                    </div>
                </aside>
            </div>
        </div>
    @endif

</div>
