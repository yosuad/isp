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

    <link rel="icon" type="image/png" href="{{ asset('assets/img/favicon.png') }}">
    <link rel="icon" href="{{ asset('assets/img/favicon.ico') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>

<body class="font-sans antialiased">
    <div class="app-wrapper">

        @include('components.sidebar-portal')

        <div class="main-content">

            @include('layouts.navigation')

            @isset($header)
                <header class="page-header">
                    {{ $header }}
                </header>
            @endisset

            <main class="page-body">
               @yield('content')
            </main>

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