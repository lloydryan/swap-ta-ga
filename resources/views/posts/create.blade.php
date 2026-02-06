<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Create Post
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST"
                  action="{{ route('posts.store') }}"
                  enctype="multipart/form-data">
                @csrf

                <textarea
                    name="content"
                    rows="4"
                    class="w-full border rounded p-3"
                    placeholder="Add a caption for your item..."
                    required
                ></textarea>

                <input
                    type="file"
                    name="media[]"
                    class="mt-3"
                    multiple
                    accept="image/*,video/*"
                />

                <p class="text-sm text-gray-500 mt-1">
                    You may upload images or videos (max 5 files, 10MB each).
                </p>

                <div class="mt-4">
                    <x-primary-button>
                        Submit Post
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
