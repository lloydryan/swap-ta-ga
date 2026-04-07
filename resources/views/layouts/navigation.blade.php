<nav
    x-data="{
        open: false,
        theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
        toggleTheme() {
            this.theme = this.theme === 'dark' ? 'light' : 'dark';
            window.setAppTheme(this.theme);
        }
    }"
    class="sticky top-0 z-40 bg-white/90 backdrop-blur shadow-[0_4px_12px_rgba(191,0,13,0.10)]"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}" class="shrink-0">
                    <x-application-logo class="h-9" />
                </a>

                <div class="hidden space-x-2 sm:flex">
                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.posts')" :active="request()->routeIs('admin.posts')">
                            Manage Posts
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('posts.feed')" :active="request()->routeIs('posts.feed')">
                            Home
                        </x-nav-link>

                        <x-nav-link :href="route('posts.mine')" :active="request()->routeIs('posts.mine')">
                            My Posts
                        </x-nav-link>

                        <x-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')">
                            Create Post
                        </x-nav-link>

                        <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
                            About
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">
                <button
                    type="button"
                    @click="toggleTheme()"
                    class="inline-flex items-center justify-center h-10 w-10 rounded-lg border border-[var(--brand-border)] bg-white text-[var(--brand-700)] hover:bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] transition"
                    :title="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                >
                    <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2.1m0 13.8V21m9-9h-2.1M5.1 12H3m15.264 6.264-1.485-1.485M7.22 7.22 5.736 5.736m12.528 0-1.485 1.485M7.22 16.78l-1.485 1.484M12 16.2a4.2 4.2 0 1 0 0-8.4 4.2 4.2 0 0 0 0 8.4Z"/>
                    </svg>
                    <svg x-show="theme === 'dark'" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21 13.09A9 9 0 1 1 10.91 3a1 1 0 0 1 1.14 1.36A7 7 0 0 0 19.64 12a1 1 0 0 1 1.36 1.09Z"/>
                    </svg>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-[var(--brand-700)] bg-gradient-to-r from-[var(--brand-500)] to-[var(--brand-800)] text-sm font-semibold text-white focus:outline-none focus:ring-2 focus:ring-[var(--brand-500)] transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button
                    type="button"
                    @click="toggleTheme()"
                    class="me-2 inline-flex items-center justify-center p-2 rounded-md border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] text-[var(--brand-700)] focus:outline-none focus:ring-2 focus:ring-[var(--brand-500)] transition"
                    :title="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                >
                    <svg x-show="theme === 'light'" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v2.1m0 13.8V21m9-9h-2.1M5.1 12H3m15.264 6.264-1.485-1.485M7.22 7.22 5.736 5.736m12.528 0-1.485 1.485M7.22 16.78l-1.485 1.484M12 16.2a4.2 4.2 0 1 0 0-8.4 4.2 4.2 0 0 0 0 8.4Z"/>
                    </svg>
                    <svg x-show="theme === 'dark'" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M21 13.09A9 9 0 1 1 10.91 3a1 1 0 0 1 1.14 1.36A7 7 0 0 0 19.64 12a1 1 0 0 1 1.36 1.09Z"/>
                    </svg>
                </button>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md border border-[var(--brand-border)] bg-gradient-to-r from-[var(--brand-50)] to-[var(--brand-100)] text-[var(--brand-700)] focus:outline-none focus:ring-2 focus:ring-[var(--brand-500)] transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white">
        <div class="pt-2 pb-3 space-y-1">
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('admin.posts')" :active="request()->routeIs('admin.posts')">
                    Manage Posts
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('posts.feed')" :active="request()->routeIs('posts.feed')">
                    Home
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('posts.mine')" :active="request()->routeIs('posts.mine')">
                    My Posts
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('posts.create')" :active="request()->routeIs('posts.create')">
                    Create Post
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('about')" :active="request()->routeIs('about')">
                    About
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-3">
            <div class="px-4">
                <div class="font-medium text-base text-[var(--brand-700)]">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-[var(--brand-700)]">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

