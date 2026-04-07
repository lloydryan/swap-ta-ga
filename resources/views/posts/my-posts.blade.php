<x-app-layout>
    <div class="flex justify-center py-6">
        <div class="w-full max-w-xl space-y-6">

            @forelse ($posts as $post)
                <x-post-card :post="$post" show-status show-offers owner-actions />
            @empty
                <p class="text-center text-gray-500">
                    You haven't posted anything yet.
                </p>
            @endforelse

        </div>
    </div>
</x-app-layout>

