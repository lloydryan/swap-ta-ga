<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Feed</h2>
    </x-slot>

    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-6">

            @forelse ($posts as $post)
                <x-post-card :post="$post" />
                <x-post-offers :post="$post" />
            @empty
                <p class="text-center text-gray-500">
                    No posts yet.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>
