<nav x-data="{ open: false }" class="bg-surface border-b border-border text-text-primary backdrop-blur-xs shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="text-xl font-semibold tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-primary to-primary-alt transition duration-200 hover:opacity-90">
                    {{ config('app.name', 'Laravel') }}
                </a>

                <div class="hidden sm:flex items-center gap-2 rounded-2xl border border-border bg-surface-elevated px-4 py-2 shadow-sm">
                    @if(auth()->check() && auth()->user()->role === 'mahasiswa')
                        <x-nav-link :href="route('mahasiswa.todos.index')" :active="request()->routeIs('mahasiswa.todos.*')">
                            {{ __('Todos') }}
                        </x-nav-link>
                    @elseif(auth()->check() && auth()->user()->role === 'admin')
                        <x-nav-link :href="route('admin.kategoris.index')" :active="request()->routeIs('admin.kategoris.*')">
                            {{ __('Kategoris') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.index')">
                            {{ __('Users') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">
                <div class="flex items-center gap-3 rounded-full border border-border bg-surface-elevated px-3 py-2 shadow-sm">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-primary to-cyan-400 text-sm font-semibold text-white shadow-glow">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-text-primary">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-text-muted">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-border text-sm leading-4 font-medium rounded-2xl text-text-primary bg-surface hover:bg-surface-elevated transition duration-200">
                            <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-2xl text-text-muted hover:text-text-primary hover:bg-surface-elevated transition duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-surface border-t border-border">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if(auth()->check() && auth()->user()->role === 'mahasiswa')
                <x-responsive-nav-link :href="route('mahasiswa.todos.index')" :active="request()->routeIs('mahasiswa.todos.*')">
                    {{ __('Todos') }}
                </x-responsive-nav-link>
            @elseif(auth()->check() && auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.kategoris.index')" :active="request()->routeIs('admin.kategoris.*')">
                    {{ __('Kategoris') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.index')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-4 border-t border-border px-4">
            <div class="font-medium text-base text-text-primary">{{ Auth::user()->name }}</div>
            <div class="font-medium text-sm text-text-muted">{{ Auth::user()->email }}</div>
        </div>
    </div>
</nav>
