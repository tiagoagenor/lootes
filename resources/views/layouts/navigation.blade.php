<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <div class="w-8 h-8 bg-[#1e3a5f] rounded-lg flex items-center justify-center mr-3">
                            <span class="text-white font-bold text-sm">L</span>
                        </div>
                        <span class="text-xl font-bold text-[#1e3a5f]">Lotes</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <!-- Início -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Início') }}
                    </x-nav-link>

                    @auth
                        @if(Auth::user()->company)
                            <!-- Projetos -->
                            <x-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                                {{ __('Projetos') }}
                            </x-nav-link>

                            <!-- Lotes -->
                            <x-nav-link :href="route('lots.index')" :active="request()->routeIs('lots.*')">
                                {{ __('Lotes') }}
                            </x-nav-link>

                            <!-- Vendas -->
                            <x-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.*')">
                                {{ __('Vendas') }}
                            </x-nav-link>

                            <!-- Configurações (apenas para Admin) -->
                            @if(Auth::user()->isAdmin())
                                <div x-data="{ open: false }" class="relative">
                                    <button @click="open = !open"
                                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none focus:text-gray-700 focus:border-gray-300 transition duration-150 ease-in-out whitespace-nowrap min-w-0">
                                        {{ __('Configurações') }}
                                        <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <div x-show="open"
                                         @click.away="open = false"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="absolute left-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">

                                        <a href="{{ route('companies.index') }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('companies.*') ? 'bg-gray-100 text-gray-900' : '' }}">
                                            {{ __('Empresas') }}
                                        </a>

                                        <a href="{{ route('company-settings.edit') }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('company-settings.*') ? 'bg-gray-100 text-gray-900' : '' }}">
                                            {{ __('Configurações') }}
                                        </a>

                                        <a href="{{ route('users.index') }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('users.*') ? 'bg-gray-100 text-gray-900' : '' }}">
                                            {{ __('Usuários') }}
                                        </a>

                                        <a href="{{ route('payment-types.index') }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 {{ request()->routeIs('payment-types.*') ? 'bg-gray-100 text-gray-900' : '' }}">
                                            {{ __('Tipos de Pagamento') }}
                                        </a>
                                    </div>
                                </div>
                            @endif
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-4">
                <!-- Company Selector -->
                @auth
                    @if(Auth::user()->company)
                        <div class="text-sm text-gray-600">
                            <span class="font-medium">{{ Auth::user()->company->name }}</span>
                            <span class="text-gray-400">•</span>
                            <span class="capitalize">{{ Auth::user()->role }}</span>
                        </div>
                    @endif
                @endauth

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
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

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Início') }}
            </x-responsive-nav-link>

            @auth
                @if(Auth::user()->company)
                    <x-responsive-nav-link :href="route('projects.index')" :active="request()->routeIs('projects.*')">
                        {{ __('Projetos') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('lots.index')" :active="request()->routeIs('lots.*')">
                        {{ __('Lotes') }}
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('sales.index')" :active="request()->routeIs('sales.*')">
                        {{ __('Vendas') }}
                    </x-responsive-nav-link>

                    @if(Auth::user()->isAdmin())
                        <div class="px-4 py-2 text-sm font-medium text-gray-500 uppercase tracking-wider">
                            {{ __('Configurações') }}
                        </div>

                        <x-responsive-nav-link :href="route('companies.index')" :active="request()->routeIs('companies.*')">
                            {{ __('Empresas') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('company-settings.edit')" :active="request()->routeIs('company-settings.*')">
                            {{ __('Configurações') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            {{ __('Usuários') }}
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('payment-types.index')" :active="request()->routeIs('payment-types.*')">
                            {{ __('Tipos de Pagamento') }}
                        </x-responsive-nav-link>
                    @endif
                @endif
            @endauth
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
