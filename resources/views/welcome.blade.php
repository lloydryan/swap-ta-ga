<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'SwapTaGa') }} | Campus Barter System</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="icon" type="image/x-icon" href="{{ asset('images/um-logo.png') }}">
        <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700&family=Sora:wght@400;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-h-screen" data-brand-shell>
            <header class="border-b border-[var(--brand-border)] bg-white/75 backdrop-blur-sm">
                <div class="mx-auto max-w-7xl px-6 py-4 flex items-center justify-between gap-4">
                    <a href="/" class="inline-flex items-center gap-3">
                        <x-application-logo />
                    </a>

                    @if (Route::has('login'))
                        <nav class="flex items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-semibold" data-brand-btn-secondary>
                                    Open Home
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold" data-brand-btn-secondary>
                                    Log In
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-white" data-brand-btn>
                                        Create Account
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </header>

            <main>
                <section class="mx-auto max-w-7xl px-6 pt-14 pb-10 grid gap-10 lg:grid-cols-2 lg:items-center">
                    <div>
                        <p class="inline-flex rounded-full px-3 py-1 text-xs font-bold tracking-wide uppercase bg-gradient-to-r from-[var(--brand-100)] to-[var(--brand-300)] text-[var(--brand-800)] border border-[var(--brand-border)]">
                            Campus Barter Platform
                        </p>
                        <h1 class="mt-5 text-4xl sm:text-5xl font-extrabold leading-tight" data-brand-title>
                            Trade smarter on campus. Swap what you have for what you need.
                        </h1>
                        <p class="mt-5 text-base sm:text-lg max-w-xl" data-brand-muted>
                            SwapTaGa is a student-focused barter system where members post items, review offers, and exchange fairly without spending cash. Built for fast, safe, community-powered trading.
                        </p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('posts.create') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-white" data-brand-btn>
                                    Post an Item
                                </a>
                                <a href="{{ route('posts.feed') }}" class="px-5 py-3 rounded-xl text-sm font-semibold" data-brand-btn-secondary>
                                    Browse Trades
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-white" data-brand-btn>
                                    Join the Campus Exchange
                                </a>
                                <a href="{{ route('login') }}" class="px-5 py-3 rounded-xl text-sm font-semibold" data-brand-btn-secondary>
                                    I already have an account
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="grid gap-4">
                        <article class="rounded-2xl p-5" data-brand-card>
                            <h2 class="text-lg font-bold" data-brand-title>How It Works</h2>
                            <ul class="mt-3 space-y-2 text-sm" data-brand-muted>
                                <li>1. Post your item and describe what you want in return.</li>
                                <li>2. Receive offers from students on campus.</li>
                                <li>3. Accept a match and complete the exchange safely.</li>
                            </ul>
                        </article>
                        <article class="rounded-2xl p-5" data-brand-card>
                            <h2 class="text-lg font-bold" data-brand-title>Why Students Use It</h2>
                            <ul class="mt-3 space-y-2 text-sm" data-brand-muted>
                                <li>No cash needed, just fair value-for-value swaps.</li>
                                <li>Reusable goods reduce waste and save money.</li>
                                <li>Built-in offer tracking helps avoid confusion.</li>
                            </ul>
                        </article>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 py-6">
                    <div class="rounded-2xl p-6 sm:p-8" data-brand-card>
                        <h2 class="text-2xl sm:text-3xl font-extrabold" data-brand-title>What You Can Trade</h2>
                        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                                <h3 class="font-bold text-[var(--brand-900)]">Books & Notes</h3>
                                <p class="mt-2 text-sm" data-brand-muted>Swap used textbooks, reviewers, and study materials.</p>
                            </div>
                            <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                                <h3 class="font-bold text-[var(--brand-900)]">Tech & Gear</h3>
                                <p class="mt-2 text-sm" data-brand-muted>Trade calculators, headphones, and school gadgets.</p>
                            </div>
                            <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                                <h3 class="font-bold text-[var(--brand-900)]">Dorm Essentials</h3>
                                <p class="mt-2 text-sm" data-brand-muted>Exchange organizers, lamps, and room items.</p>
                            </div>
                            <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                                <h3 class="font-bold text-[var(--brand-900)]">Clothes & More</h3>
                                <p class="mt-2 text-sm" data-brand-muted>Give pre-loved pieces a second life on campus.</p>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mx-auto max-w-7xl px-6 pt-6 pb-16">
                    <div class="rounded-2xl p-6 sm:p-8 text-center" data-brand-card>
                        <h2 class="text-2xl sm:text-3xl font-extrabold" data-brand-title>Ready to start bartering?</h2>
                        <p class="mt-3 text-sm sm:text-base max-w-2xl mx-auto" data-brand-muted>
                            Join the campus network, list your first item, and connect with students who value practical, sustainable exchange.
                        </p>
                        <div class="mt-6 flex flex-wrap justify-center gap-3">
                            @auth
                                <a href="{{ route('posts.create') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-white" data-brand-btn>
                                    Create a Listing
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl text-sm font-semibold text-white" data-brand-btn>
                                    Sign Up Free
                                </a>
                                <a href="{{ route('login') }}" class="px-5 py-3 rounded-xl text-sm font-semibold" data-brand-btn-secondary>
                                    Log In
                                </a>
                            @endauth
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>

