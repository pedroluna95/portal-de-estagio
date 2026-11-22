<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>NEXO - Portal de Estágio</title>
    <link rel="icon" type="image/png" href="{{ asset('documents/Nexo_Logo.png') }}"/>
    <link rel="apple-touch-icon" href="{{ asset('documents/Nexo_Logo.png') }}"/>

    {{-- Anti-FOUC: aplica tema antes do render --}}
    <script>
        (function () {
            var saved = localStorage.getItem('nexo-theme');
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Tailwind e Fontes -->
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
</head>
<body class="min-h-screen bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 transition-colors duration-200">
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
    <script src="/js/password-toggle.js?v=2"></script>
    <script src="/js/theme-toggle.js?v=1"></script>
</body>
</html>
