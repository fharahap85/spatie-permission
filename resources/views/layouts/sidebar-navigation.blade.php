<nav class="h-screen bg-white shadow-md w-64 fixed top-0 left-0 mt-0 overflow-y-auto">
    <ul class="space-y-2 p-4">
        <li>
            <x-sidebar-link :href="('dashboard')" :active="request()->routeIs('dashboard')">
                <i class="fas fa-th-large mr-3"></i> {{ __('Dashboard') }}
            </x-sidebar-link>
        </li>

        @can('view permissions')
            <li>
                <x-sidebar-link :href="('permissions')" :active="request()->routeIs('permissions.index')">
                    <i class="fas fa-user-shield mr-3"></i> {{ __('Permissions') }}
                </x-sidebar-link>
            </li>
        @endcan

        @can('view roles')
            <li>
                <x-sidebar-link :href="('roles')" :active="request()->routeIs('roles.index')">
                    <i class="fas fa-user-tag mr-3"></i> {{ __('Roles') }}
                </x-sidebar-link>
            </li>
        @endcan

        @can('view articles')
            <li>
                <x-sidebar-link :href="('articles')" :active="request()->routeIs('articles.index')">
                    <i class="fas fa-newspaper mr-3"></i> {{ __('Articles') }}
                </x-sidebar-link>
            </li>
        @endcan

        @can('view users')
            <li>
                <x-sidebar-link :href="('users')" :active="request()->routeIs('users.index')">
                    <i class="fas fa-users-cog mr-3"></i> {{ __('Users') }}
                </x-sidebar-link>
            </li>
        @endcan

        <li>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-sidebar-link :href="('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                    <i class="fas fa-sign-out-alt mr-3"></i> {{ __('Sign Out') }}
                </x-sidebar-link>
            </form>
        </li>
    </ul>
</nav>