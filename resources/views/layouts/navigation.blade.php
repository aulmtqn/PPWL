@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';

    $menu = [
        ['label' => 'Home',     'route' => 'home',     'active' => 'home'],
        ['label' => 'About',    'route' => 'about',    'active' => 'about'],
        ['label' => 'Projects', 'route' => 'projects', 'active' => 'projects*'],
        ['label' => 'Contact',  'route' => 'contact',  'active' => 'contact*'],
    ];

    if ($isAdmin) {
        $menu = array_merge([
            ['label' => 'Dashboard',      'route' => 'post.dashboard.index', 'active' => 'post.dashboard.*'],
            ['label' => 'Kelola Project', 'route' => 'post.projects.index',  'active' => 'post.projects.*'],
            ['label' => 'Skills',         'route' => 'post.skills.index',    'active' => 'post.skills.*'],
            ['label' => 'Messages',       'route' => 'post.contacts.index',  'active' => 'post.contacts.*'],
        ], $menu);
    } elseif (auth()->check()) {
        array_unshift($menu, ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard']);
    }
@endphp

<nav x-data="{ open: false }" aria-label="Navigasi utama" class="bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" aria-label="Beranda Portofolio" class="inline-flex items-center min-h-[44px] min-w-[44px] rounded px-1">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($menu as $item)
                        <x-nav-link :href="route($item['route'])" :active="request()->routeIs($item['active'])">
                            {{ $item['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button type="button" class="inline-flex items-center min-h-[44px] px-3 py-2 border border-gray-500 text-sm leading-4 font-medium rounded-md text-gray-800 bg-white hover:bg-gray-50 active:bg-gray-100 transition ease-in-out duration-150">
                                <span>{{ Auth::user()->name }}</span>

                                <span class="ms-1.5" aria-hidden="true">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('post.profile-saya')">
                                {{ __('Profile Saya') }}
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
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center min-h-[44px] px-3 text-sm font-medium text-gray-800 hover:text-blue-700 active:text-blue-800 rounded">Log in</a>
                @endauth
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button type="button"
                        @click="open = ! open"
                        :aria-expanded="open.toString()"
                        aria-controls="mobile-nav-menu"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[44px] min-w-[44px] px-3 py-2 rounded-md border border-gray-500 text-sm font-medium text-gray-800 bg-white hover:bg-gray-100 active:bg-gray-200 transition duration-150 ease-in-out">
                    <svg aria-hidden="true" class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <div id="mobile-nav-menu" :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($menu as $item)
                <x-responsive-nav-link :href="route($item['route'])" :active="request()->routeIs($item['active'])">
                    {{ $item['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-2 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-900">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-700">{{ Auth::user()->email }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('post.profile-saya')">
                        {{ __('Profile Saya') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')">Log in</x-responsive-nav-link>
                </div>
            @endauth
        </div>
    </div>
</nav>
