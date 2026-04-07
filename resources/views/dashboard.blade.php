<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl leading-tight" data-brand-title>
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10 px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <section class="rounded-2xl p-6" data-brand-card>
                <h3 class="text-xl font-bold" data-brand-title>Welcome to SwapTaGa</h3>
                <p class="mt-2 text-sm sm:text-base" data-brand-muted>
                    You are logged in. Start posting items, review trade offers, and complete fair campus barter exchanges.
                </p>
                <div class="mt-5">
                    <a href="{{ route('posts.create') }}" class="inline-block px-4 py-2 rounded-lg text-sm font-semibold text-white" data-brand-btn>
                        + Create Post
                    </a>
                </div>
            </section>

            @if(session('success'))
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

