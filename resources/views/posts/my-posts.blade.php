<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">My Posts</h2>
    </x-slot>

    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-6">

            @forelse ($posts as $post)
                <x-post-card :post="$post" show-status />
                <x-post-offers :post="$post" />
            @empty
                <p class="text-center text-gray-500">
                    You haven’t posted anything yet.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>
