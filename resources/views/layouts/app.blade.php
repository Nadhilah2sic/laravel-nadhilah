<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Klinik Hewan Peliharaan') — {{ config('clinic.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col">
    @include('partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 bg-white/70">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-1 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <span>© {{ date('Y') }} {{ config('clinic.name') }} · {{ config('clinic.tagline') }}</span>
            <span>Butuh bantuan? {{ config('clinic.phone') }} · {{ config('clinic.hours') }}</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
