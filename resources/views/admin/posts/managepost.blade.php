<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Admin · Posts</h2>
    </x-slot>

    <!-- Filter Tabs -->
    <div class="flex justify-center mt-4">
        <div class="flex gap-4">
            <a href="{{ route('admin.posts.pending') }}"
               class="px-3 py-1 rounded {{ request()->routeIs('admin.posts.pending') ? 'bg-blue-600 text-white' : 'bg-gray-200' }}">
                Pending
            </a>

            <a href="{{ route('admin.posts.approved') }}"
               class="px-3 py-1 rounded {{ request()->routeIs('admin.posts.approved') ? 'bg-green-600 text-white' : 'bg-gray-200' }}">
                Approved
            </a>

            <a href="{{ route('admin.posts.rejected') }}"
               class="px-3 py-1 rounded {{ request()->routeIs('admin.posts.rejected') ? 'bg-red-600 text-white' : 'bg-gray-200' }}">
                Rejected
            </a>
        </div>
    </div>

    <!-- Posts -->
    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-6">

            @forelse ($posts as $post)
                <x-post-card
                    :post="$post"
                    show-status
                    :admin-actions="request()->routeIs('admin.posts.pending') || request()->routeIs('admin.posts.approved')"
                />
            @empty
                <p class="text-center text-gray-500">
                    No posts found.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>

