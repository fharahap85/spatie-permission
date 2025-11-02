<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/img/paypal-logo.svg') }}" type="image/x-icon">
    <title>
        @hasSection('title')
            {{ config('app.name') }} | @yield('title')
        @elseif(isset($pageTitle))
            {{ config('app.name') }} | {{ $pageTitle }}
        @else
            {{ config('app.name') }}
        @endif
    </title>


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <!-- Alpine Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-figtree antialiased bg-gray-100">
    <div x-data="{ sidebarOpen: false, sidebarCollapsed: false }" class="min-h-screen sm:flex">

        <!-- Sidebar -->
        <aside
            :class="{
                'translate-x-0': sidebarOpen,
                '-translate-x-full': !sidebarOpen,
                'lg:w-64': !sidebarCollapsed,
                'lg:w-20': sidebarCollapsed
            }"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gray-300 text-green-900 transform transition-transform duration-300 ease-in-out lg:static lg:translate-x-0">
            @include('layouts.navigation')
        </aside>
        <!-- End Sidebar -->

        <!-- Overlay for mobile sidebar -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false"
            class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">

            <!-- Header -->
            @include('layouts.header')
            <!-- EndHeader -->

            <!-- Optional Header -->
            @isset($header)
                <div class="bg-white shadow px-4 py-2">
                    {{ $header }}
                </div>
            @endisset

            <!-- Main Content -->
            <main class="flex-1 px-4 py-6 md:px-6">
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: 'toast-top-right',
            timeOut: 3000,
            showMethod: 'fadeIn',
            hideMethod: 'fadeOut',
        };
    </script>

    @isset($script)
        {{ $script }}
    @endisset

    <style>
        .dataTables_filter {
            margin-bottom: 20px;
        }

        #studentTable {
            margin-top: 20px;
        }
    </style>
</body>

</html>
