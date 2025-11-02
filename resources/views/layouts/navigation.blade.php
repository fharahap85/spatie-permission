<div class="flex items-center justify-between p-4">
    <a href="{{ route('dashboard') }}" class="text-2xl font-bold" x-show="!sidebarCollapsed"><img
            src="{{ asset('assets/img/paypal-logo.svg') }}" alt=""></a>
    <button @click="sidebarCollapsed = !sidebarCollapsed" class="p-2  lg:block hidden">
        <svg :class="{ 'hidden': sidebarCollapsed }" class="w-5 h-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
        </svg>
        <svg :class="{ 'hidden': !sidebarCollapsed }" class="w-5 h-5" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12h16" />
        </svg>
    </button>
    <button @click="sidebarOpen = false" class="p-2  lg:hidden">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>

<div class="space-y-2 pl-4">
    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="flex items-center space-x-2 py-2 px-3 ">
        <span class="text-lg">🏠</span>
        <span x-show="!sidebarCollapsed" class="transition-all duration-200">Dashboard</span>
    </x-nav-link>
</div>
<div x-data="{ open: {{ request()->routeIs('permissions.index', 'roles.index', 'articles.index', 'users.index') ? 'true' : 'false' }} }" class="pl-4 my-2">
    <button @click="open = !open" @class([
        'flex items-center justify-between w-full py-2 px-3 hover:bg-white',
        'bg-white text-hijau' => request()->routeIs(
            'permissions.index',
            'roles.index',
            'articles.index',
            'users.index'),
    ])>
        <div class="flex items-center space-x-2">
            <span class="text-lg">👤</span> {{-- Ikon untuk Manajemen User --}}
            <span x-show="!sidebarCollapsed" class="transition-all duration-200">Manajemen User</span>
        </div>
        <svg x-show="!sidebarCollapsed" :class="{ 'rotate-180': open }"
            class="w-4 h-4 transform transition-transform duration-200" fill="none" stroke="currentColor"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <div x-show="open" x-collapse x-cloak class="ml-6 space-y-1">
        @can('view permissions')
            <x-nav-link :href="route('permissions.index')" :active="request()->routeIs('permissions.index')" class="flex items-center space-x-2 py-2 px-3 ">
                <span class="text-lg">🛡️</span>
                <span x-show="!sidebarCollapsed" class="transition-all duration-200">Permissions</span>
            </x-nav-link>
        @endcan
        @can('view roles')
            <x-nav-link :href="route('roles.index')" :active="request()->routeIs('roles.index')" class="flex items-center space-x-2 py-2 px-3 ">
                <span class="text-lg">🎭</span>
                <span x-show="!sidebarCollapsed" class="transition-all duration-200">Roles</span>
            </x-nav-link>
        @endcan
        @can('view articles')
            <x-nav-link :href="route('articles.index')" :active="request()->routeIs('articles.index')" class="flex items-center space-x-2 py-2 px-3 ">
                <span class="text-lg">📄</span>
                <span x-show="!sidebarCollapsed" class="transition-all duration-200">Articles</span>
            </x-nav-link>
        @endcan
        @can('view users')
            <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.index')" class="flex items-center space-x-2 py-2 px-3 ">
                <span class="text-lg">👥</span>
                <span x-show="!sidebarCollapsed" class="transition-all duration-200">Users</span>
            </x-nav-link>
        @endcan
    </div>
</div>
