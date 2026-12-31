<nav x-data="{ open: false }" class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo-ntb.png') }}" 
                             class="h-8 w-auto object-contain">
                        <span class="text-sm font-semibold text-slate-900 tracking-tight">
                            Rekap Publikasi
                        </span>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-stretch sm:ml-8 space-x-6">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('publikasi.index') }}"
                       class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('publikasi.*') ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
                        Publikasi
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('platform.index') }}"
                           class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('platform.*') ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
                            Platform
                        </a>
                        <a href="{{ route('kategori.index') }}"
                           class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('kategori.*') ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
                            Kategori
                        </a>
                        <a href="{{ route('user.index') }}"
                           class="inline-flex items-center px-1 border-b-2 text-sm font-medium transition {{ request()->routeIs('user.*') ? 'border-slate-900 text-slate-900' : 'border-transparent text-slate-500 hover:text-slate-800 hover:border-slate-300' }}">
                            Pengguna
                        </a>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6 gap-3">
                <span class="px-2 py-0.5 text-xs font-medium rounded bg-slate-100 text-slate-600 border border-slate-200 capitalize">
                    {{ Auth::user()->role }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-1.5 px-2 py-1.5 text-sm font-medium text-slate-700 hover:text-slate-900 focus:outline-none transition">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil Saya
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-slate-200 bg-white">
        <div class="py-2 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('publikasi.index')" :active="request()->routeIs('publikasi.*')">
                Publikasi
            </x-responsive-nav-link>
            @if(Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('platform.index')" :active="request()->routeIs('platform.*')">
                    Platform
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*')">
                    Kategori
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.index')" :active="request()->routeIs('user.*')">
                    Pengguna
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="py-3 border-t border-slate-200">
            <div class="px-4 mb-2">
                <div class="font-medium text-sm text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-xs text-slate-500 capitalize">{{ Auth::user()->role }} · {{ Auth::user()->email }}</div>
            </div>
            <x-responsive-nav-link :href="route('profile.edit')">
                Profil Saya
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Keluar
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>