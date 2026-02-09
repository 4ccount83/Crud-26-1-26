<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Multi-Auth App')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Primary Navigation Menu -->
    <div class="px-4 mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="flex items-center shrink-0">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block w-auto text-gray-800 fill-current h-9" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users*')">
                                {{ __('User Management') }}
                            </x-nav-link>
                             <x-nav-link :href="route('reservations.index')" :active="request()->routeIs('reservations*')">
                                {{ __('Reservations') }}
                            </x-nav-link>
                            <x-nav-link :href="route('reservationists.index')" :active="request()->routeIs('reservationists*')">
                                {{ __('Reservationists') }}
                            </x-nav-link>
                        @elseif(auth()->user()->isMember())
                            <x-nav-link :href="route('member.dashboard')" :active="request()->routeIs('member.dashboard')">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                           <x-nav-link :href="route('events.index')" :active="request()->routeIs('events*')">
                                {{ __('My Events') }}
                            </x-nav-link>
                            <x-nav-link :href="route('member.profile')" :active="request()->routeIs('member.profile')">
                                {{ __('Profile') }}
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('guest.dashboard')" :active="request()->routeIs('guest.dashboard')">
                                {{ __('Dashboard') }}
                            </x-nav-link>
                            <x-nav-link :href="route('guest.profile')" :active="request()->routeIs('guest.profile')">
                                {{ __('Profile') }}
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition duration-150 ease-in-out bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none">
                                <div class="flex items-center">
                                    @if(auth()->user()->profile_picture)
                                        <img src="{{ asset('storage/' . auth()->user()->profile_picture) }}" alt="{{ Auth::user()->name }}" class="object-cover w-8 h-8 mr-2 rounded-full">
                                    @endif
                                    <div>{{ Auth::user()->name }}</div>
                                    <span class="ms-2 px-2 py-1 text-xs rounded-full 
                                        {{ auth()->user()->role === 'admin' ? 'bg-blue-100 text-blue-800' : '' }}
                                        {{ auth()->user()->role === 'member' ? 'bg-green-100 text-green-800' : '' }}
                                        {{ auth()->user()->role === 'guest' ? 'bg-purple-100 text-purple-800' : '' }}">
                                        {{ ucfirst(Auth::user()->role) }}
                                    </span>
                                </div>

                                <div class="ms-1">
                                    <svg class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            @if(auth()->user()->isAdmin())
                                <x-dropdown-link :href="route('admin.profile')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                                
                            @elseif(auth()->user()->isMember())
                                <x-dropdown-link :href="route('member.profile')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                            @else
                                <x-dropdown-link :href="route('guest.profile')">
                                    {{ __('Profile') }}
                                </x-dropdown-link>
                            @endif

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
                @else
                    <a href="{{ route('login') }}" class="mr-4 text-sm text-gray-700 hover:text-gray-900">Login</a>
                    <a href="{{ route('register') }}" class="text-sm text-gray-700 hover:text-gray-900">Register</a>
                @endauth
            </div>

            <!-- Hamburger -->
            <div class="flex items-center -me-2 sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-gray-400 transition duration-150 ease-in-out rounded-md hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                    <svg class="w-6 h-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        @auth
            <div class="pt-2 pb-3 space-y-1">
                @if(auth()->user()->isAdmin())
                    <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users*')">
                        {{ __('User Management') }}
                    </x-responsive-nav-link>
                @elseif(auth()->user()->isMember())
                    <x-responsive-nav-link :href="route('member.dashboard')" :active="request()->routeIs('member.dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('member.profile')" :active="request()->routeIs('member.profile')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                @else
                    <x-responsive-nav-link :href="route('guest.dashboard')" :active="request()->routeIs('guest.dashboard')">
                        {{ __('Dashboard') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('guest.profile')" :active="request()->routeIs('guest.profile')">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>
                @endif
            </div>

            <!-- Responsive Settings Options -->
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="text-base font-medium text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                    <span class="inline-block mt-2 px-2 py-1 text-xs rounded-full 
                        {{ auth()->user()->role === 'admin' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ auth()->user()->role === 'member' ? 'bg-green-100 text-green-800' : '' }}
                        {{ auth()->user()->role === 'guest' ? 'bg-purple-100 text-purple-800' : '' }}">
                        {{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>

                <div class="mt-3 space-y-1">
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
        @endauth
    </div>
</nav>

    <main class="px-4 py-6 mx-auto max-w-7xl">
        @if(session('success'))
            <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="px-4 py-3 mb-4 text-red-700 bg-red-100 border border-red-400 rounded">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>