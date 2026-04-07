<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Admin Dashboard</h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <div class="bg-white p-6 rounded shadow">
            <p class="text-lg font-semibold">Welcome, Admin 👋</p>

            <div class="mt-4">
                <a
                    href="{{ route('admin.posts') }}"
                    class="text-blue-600 hover:underline"
                >
                    Manage Posts →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

