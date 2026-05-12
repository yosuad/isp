<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @isset($header)
            {{ strip_tags($header) }}
        @endisset — {{ config('app.name') }}
    </title>

    <!-- favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="app-wrapper">

        <!-- Sidebar -->
        @include('components.sidebar')

        <!-- Contenido principal -->
        <div class="main-content">

            <!-- Topbar de Breeze -->
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="page-header">
                    {{ $header }}
                </header>
            @endisset

            <!-- Page Content -->
            <main class="page-body">
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="app-footer">
                <p class="app-footer__text">
                    Desarrollado y administrado por
                    <a href="https://wiquiweb.co" target="_blank" class="app-footer__link">Wiquiweb</a>
                </p>
            </footer>

        </div>
    </div>
       @stack('scripts')

</body>

</html>