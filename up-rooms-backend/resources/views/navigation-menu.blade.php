<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-3">
                <!-- Mobile Sidebar Toggle -->
                <button type="button" @click="sidebarOpen = !sidebarOpen" class="lg:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div class="hidden sm:flex items-center gap-2 text-sm text-slate-500">
                    <span class="font-semibold text-emerald-700">Université de Parakou</span>
                    <span>/</span>
                    <span>Administration UP-ROOMS</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.exports.planning.pdf') }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200 transition">
                    PDF Planning
                </a>
                <a href="{{ route('admin.exports.salles.pdf') }}" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-slate-100 text-slate-700 hover:bg-slate-200 border border-slate-200 transition">
                    PDF Salles
                </a>

                <!-- Settings Dropdown -->
                <div class="ms-2 relative">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <button class="flex items-center gap-2 text-sm border border-slate-200 rounded-full p-1 pr-3 hover:bg-slate-50 transition">
                                    <img class="size-7 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                    <span class="hidden sm:inline text-xs font-medium text-slate-700">{{ Auth::user()->name }}</span>
                                </button>
                            @else
                                <span class="inline-flex rounded-md">
                                    <button type="button" class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm leading-4 font-medium rounded-lg text-slate-700 bg-white hover:bg-slate-50 focus:outline-none transition">
                                        <span>{{ Auth::user()->name }}</span>
                                        <span class="ms-2 px-1.5 py-0.5 text-[10px] font-semibold rounded bg-emerald-100 text-emerald-800">{{ Auth::user()->role }}</span>
                                        <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </x-slot>

                        <x-slot name="content">
                            <div class="block px-4 py-2 text-xs text-slate-400">
                                Gestion du compte
                            </div>

                            <x-dropdown-link href="{{ route('profile.show') }}">
                                Mon profil
                            </x-dropdown-link>

                            @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                    Tokens API
                                </x-dropdown-link>
                            @endif

                            <div class="border-t border-slate-200"></div>

                            <form method="POST" action="{{ route('logout') }}" x-data>
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                    Déconnexion
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </div>
        </div>
    </div>
</nav>
