<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-xs sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center min-w-0">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->user()->isAdmin() ? route('dashboard') : route('reports.index') }}"
                       class="flex items-center gap-2.5 py-1 rounded-lg focus:outline-none">
                        <img src="{{ asset('images/logo-dynagear.png') }}"
                             alt="PT. Dyna Gear Pandu Surabaya"
                             class="block h-9 sm:h-10 w-auto object-contain">
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <div class="hidden sm:flex sm:items-center sm:space-x-4 lg:space-x-6 sm:ms-6 lg:ms-10">
                    @if(auth()->user()->isAdmin())
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Daftar Laporan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Perusahaan') }}
                        </x-nav-link>
                        <x-nav-link :href="route('devices.index')" :active="request()->routeIs('devices.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Devices') }}
                        </x-nav-link>
                        <x-nav-link :href="route('electromotors.index')" :active="request()->routeIs('electromotors.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Electromotor') }}
                        </x-nav-link>
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Manajemen User') }}
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')" class="whitespace-nowrap text-sm font-medium">
                            {{ __('Daftar Laporan Commissioning') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown (Profil & Logout) -->
            <div class="hidden sm:flex sm:items-center sm:ms-4 shrink-0">
                <x-dropdown align="right" width="52">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 text-sm leading-4 font-medium rounded-lg text-gray-700 bg-gray-50/70 hover:bg-gray-100 hover:text-gray-900 focus:outline-none transition ease-in-out duration-150">
                            <span class="max-w-[140px] truncate">{{ Auth::user()->name }}</span>
                            <span class="hidden md:inline-block px-1.5 py-0.5 text-[10px] font-bold uppercase rounded {{ auth()->user()->isAdmin() ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                            </span>
                            <svg class="fill-current h-4 w-4 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l4 4a1 1 0 01-0 1.414l-4 4a1 1 0 01-1.414 0L10 11.586l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="text-xs font-semibold text-gray-800 truncate">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        </div>

                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    class="text-red-600 hover:text-red-700 hover:bg-red-50"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Responsive Menu -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-700 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-50/60 border-t border-gray-100">
        <div class="pt-2 pb-3 space-y-1 px-2">
            @if(auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                    {{ __('Daftar Laporan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')">
                    {{ __('Perusahaan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('devices.index')" :active="request()->routeIs('devices.*')">
                    {{ __('Devices') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('electromotors.index')" :active="request()->routeIs('electromotors.*')">
                    {{ __('Electromotor') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    {{ __('Manajemen User') }}
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')">
                    {{ __('Daftar Laporan Commissioning') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-gray-200 bg-white">
            <div class="px-4 flex items-center justify-between">
                <div class="min-w-0">
                    <div class="font-medium text-base text-gray-800 truncate">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-xs text-gray-500 truncate">{{ Auth::user()->email }}</div>
                </div>
                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded {{ auth()->user()->isAdmin() ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                </span>
            </div>

            <div class="mt-3 space-y-1 px-2">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            class="text-red-600 hover:text-red-700"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>