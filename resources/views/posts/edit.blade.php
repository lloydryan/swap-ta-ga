<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Post</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

            @if ($errors->any())
                <div class="mb-4 text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <form
                method="POST"
                action="{{ route('posts.update', $post) }}"
                enctype="multipart/form-data"
            >
                @csrf
                @method('PATCH')

                <textarea
                    name="content"
                    rows="4"
                    class="w-full border rounded p-3"
                    placeholder="Edit your post content..."
                    required
                >{{ old('content', $post->content) }}</textarea>

                <div class="mt-3">
                    <label class="block text-sm text-gray-700 mb-1">
                        Replace images (optional)
                    </label>
                    <input
                        type="file"
                        name="media[]"
                        accept="image/*"
                        multiple
                        class="block w-full text-sm"
                    >
                    <p class="text-sm text-gray-500 mt-1">
                        Leave this empty to keep current images. Max 5 images.
                    </p>
                </div>

                <p class="text-sm text-gray-500 mt-3">
                    Post status is managed by admin.
                </p>

                <div class="mt-4 flex gap-2">
                    <x-primary-button>
                        Save Changes
                    </x-primary-button>

                    <a href="{{ route('posts.mine') }}" class="px-4 py-2 bg-gray-200 text-gray-800 rounded">
                        Cancel
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

