<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-stone-200 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-stone-900">
                <x-application-logo class="h-8 w-8" />
                <span class="text-lg tracking-tight">{{ config('app.name') }}</span>
            </a>
            <div class="hidden gap-6 sm:flex">
                <x-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')">Template</x-nav-link>
                @auth
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'invitations.*', 'orders.*')">Undangan Saya</x-nav-link>
                    @if (auth()->user()->isAdmin())
                        <x-nav-link href="/admin">Admin</x-nav-link>
                    @endif
                @endauth
            </div>
        </div>

        <div class="hidden items-center gap-3 sm:flex">
            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-1 rounded-md px-3 py-2 text-sm font-medium text-stone-600 hover:text-stone-900">
                            {{ Auth::user()->name }}
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profil</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-full bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Daftar Gratis</a>
            @endauth
        </div>

        <button @click="open = !open" class="rounded-md p-2 text-stone-500 sm:hidden" :aria-expanded="open.toString()" aria-label="Menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path :class="{ 'hidden': open }" stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/><path :class="{ 'hidden': !open }" class="hidden" stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div x-show="open" x-cloak class="border-t border-stone-200 pb-3 sm:hidden">
        <x-responsive-nav-link :href="route('templates.index')">Template</x-responsive-nav-link>
        @auth
            <x-responsive-nav-link :href="route('dashboard')">Undangan Saya</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('profile.edit')">Profil</x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</x-responsive-nav-link>
            </form>
        @else
            <x-responsive-nav-link :href="route('login')">Masuk</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('register')">Daftar</x-responsive-nav-link>
        @endauth
    </div>
</nav>
