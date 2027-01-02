<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MailSYS - @yield('title', 'Inicio')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <script>
        (function() {
            const savedTheme = localStorage.getItem('mailsys_theme') || 'auto';
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            const resolved = (savedTheme === 'auto') ? (prefersDark ? 'dark' : 'light') : savedTheme;
            document.documentElement.setAttribute('data-theme', resolved);
        })();
    </script>
</head>
<body>
@auth
    @includeIf('layouts.navbar')

    <div class="main-container">
        @includeIf('layouts.sidebar')

        <main class="content-area">
            @yield('content')
        </main>
    </div>

    @includeIf('layouts.modal')
@else
    <main>
        @yield('content')
    </main>
@endauth

    <script src="{{ asset('js/theme.js') }}" defer></script>
    @auth
        <script src="{{ asset('js/sidebar.js') }}" defer></script>
        <script src="{{ asset('js/modal.js') }}" defer></script>
    @endauth
    @stack('scripts')
</body>
</html>