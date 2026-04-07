<x-app-layout>
    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-6">

            @forelse ($posts as $post)
                <x-post-card :post="$post" show-offers />
            @empty
                <p class="text-center text-gray-500">
                    No posts yet.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>

