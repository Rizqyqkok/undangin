<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-ink/[0.07] bg-paper/95 backdrop-blur-sm">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="{{ route('home') }}" class="group flex items-center gap-2.5 text-ink">
                <x-application-logo class="h-8 w-8 transition duration-200 group-hover:scale-[1.03]" />
                <span class="font-serif text-[1.45rem] font-semibold leading-none tracking-tight">{{ config('app.name') }}</span>
            </a>
            <div class="hidden items-center gap-1 sm:flex">
                <x-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')">Koleksi Template</x-nav-link>
                @auth
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'invitations.*', 'orders.*')">Undangan Saya</x-nav-link>
                    @if (auth()->user()->isAdmin())
                        <x-nav-link href="/admin">Admin</x-nav-link>
                    @endif
                @endauth
            </div>
        </div>

        <div class="hidden items-center gap-2.5 sm:flex">
            @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="inline-flex min-h-[40px] items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-sm font-medium text-ink ring-1 ring-ink/10 transition hover:bg-linen/70">
                            <span class="flex h-6 w-6 items-center justify-center rounded-full bg-ink text-[11px] font-semibold text-gold-foil">{{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            <svg class="h-3.5 w-3.5 text-taupe" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('dashboard')">Undangan Saya</x-dropdown-link>
                        <x-dropdown-link :href="route('profile.edit')">Pengaturan Profil</x-dropdown-link>
                        <div class="my-1 border-t border-ink/[0.07]"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-wine hover:bg-wine-soft">Keluar</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            @else
                <a href="{{ route('login') }}" class="inline-flex min-h-[40px] items-center rounded-full px-4 text-sm font-medium text-taupe transition hover:text-ink">Masuk</a>
                <a href="{{ route('register') }}" class="btn-ink !min-h-[40px] !px-4 !py-2 text-sm">Buat Undangan</a>
            @endauth
        </div>

        <div class="flex items-center gap-2 sm:hidden">
            @guest
                <a href="{{ route('register') }}" class="btn-ink !min-h-[38px] !px-3.5 !py-1.5 !text-xs">Daftar</a>
            @endguest
            <button type="button" @click="open = !open" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-ink ring-1 ring-ink/10 bg-white active:scale-95" :aria-expanded="open.toString()" aria-label="Menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path :class="{ 'hidden': open }" stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/>
                    <path :class="{ 'hidden': !open }" class="hidden" stroke-linecap="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak x-transition.opacity.duration.150ms class="border-t border-ink/[0.07] bg-white px-4 py-3 shadow-lg sm:hidden">
        <div class="space-y-1">
            <x-responsive-nav-link :href="route('templates.index')" :active="request()->routeIs('templates.*')">Koleksi Template</x-responsive-nav-link>
            @auth
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'invitations.*', 'orders.*')">Undangan Saya</x-responsive-nav-link>
                @if (auth()->user()->isAdmin())
                    <x-responsive-nav-link href="/admin">Panel Admin</x-responsive-nav-link>
                @endif
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">Pengaturan Profil</x-responsive-nav-link>
                <div class="my-2 border-t border-ink/[0.07]"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="!text-wine">Keluar</x-responsive-nav-link>
                </form>
            @else
                <x-responsive-nav-link :href="route('login')" :active="request()->routeIs('login')">Masuk</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('register')" :active="request()->routeIs('register')">Daftar Gratis</x-responsive-nav-link>
            @endauth
        </div>
    </div>
</nav>
