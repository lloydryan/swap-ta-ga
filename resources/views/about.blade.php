<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'SwapTaGa') }} | About</title>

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

                    <nav class="flex items-center gap-3">
                        <a href="{{ route('posts.feed') }}" class="px-4 py-2 rounded-lg text-sm font-semibold" data-brand-btn-secondary>Back to Feed</a>
                    </nav>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-6 py-12 space-y-8">
                <section class="rounded-2xl p-7" data-brand-card>
                    <p class="inline-flex rounded-full px-3 py-1 text-xs font-bold tracking-wide uppercase bg-gradient-to-r from-[var(--brand-100)] to-[var(--brand-300)] text-[var(--brand-800)] border border-[var(--brand-border)]">
                        About SwapTaGa
                    </p>
                    <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold leading-tight" data-brand-title>Campus bartering made simple, practical, and fair.</h1>
                    <p class="mt-4 text-base sm:text-lg max-w-3xl" data-brand-muted>
                        SwapTaGa is a student-first barter platform where people exchange value through offers instead of cash. It is designed to make item trading easier for campus life while promoting reuse, savings, and stronger community connections.
                    </p>
                </section>

                <section class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <article class="rounded-2xl p-5" data-brand-card>
                        <h2 class="text-xl font-bold" data-brand-title>Offer-Based Trading</h2>
                        <p class="mt-2 text-sm" data-brand-muted>Students post what they have, define what they need, and receive offers in one organized thread.</p>
                    </article>
                    <article class="rounded-2xl p-5" data-brand-card>
                        <h2 class="text-xl font-bold" data-brand-title>Media-Supported Listings</h2>
                        <p class="mt-2 text-sm" data-brand-muted>Posts support multiple photos and media previews so users can evaluate condition and value before offering.</p>
                    </article>
                    <article class="rounded-2xl p-5" data-brand-card>
                        <h2 class="text-xl font-bold" data-brand-title>Selection Workflow</h2>
                        <p class="mt-2 text-sm" data-brand-muted>Owners can review offers and choose the best one clearly, with a transaction trail for accountability.</p>
                    </article>
                </section>

                <section class="rounded-2xl p-6 sm:p-8" data-brand-card>
                    <h2 class="text-2xl sm:text-3xl font-extrabold" data-brand-title>Core Features</h2>
                    <div class="mt-5 grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                            <h3 class="font-bold text-[var(--brand-700)]">User Feed</h3>
                            <p class="mt-2 text-sm" data-brand-muted>Browse approved campus listings in one clean feed with fast media preview and offer access.</p>
                        </div>
                        <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                            <h3 class="font-bold text-[var(--brand-700)]">My Posts Manager</h3>
                            <p class="mt-2 text-sm" data-brand-muted>Create, edit, and monitor your own listings and offer status from a dedicated personal view.</p>
                        </div>
                        <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                            <h3 class="font-bold text-[var(--brand-700)]">Admin Moderation</h3>
                            <p class="mt-2 text-sm" data-brand-muted>Admins approve or reject posts to keep content relevant, safe, and valuable for students.</p>
                        </div>
                        <div class="rounded-xl border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] p-4">
                            <h3 class="font-bold text-[var(--brand-700)]">Proof & Closure</h3>
                            <p class="mt-2 text-sm" data-brand-muted>Accepted offers support proof upload to close exchanges with better documentation and trust.</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-2xl p-6 sm:p-8" data-brand-card>
                    <h2 class="text-2xl sm:text-3xl font-extrabold" data-brand-title>Benefits for Students</h2>
                    <ul class="mt-4 space-y-2 text-sm sm:text-base" data-brand-muted>
                        <li>1. Save money by trading unused items for what you need.</li>
                        <li>2. Reduce waste through reuse and longer item lifecycles.</li>
                        <li>3. Find relevant items locally within your own campus community.</li>
                        <li>4. Encourage practical collaboration between students and organizations.</li>
                    </ul>
                </section>
            </main>
        </div>
    </body>
</html>


