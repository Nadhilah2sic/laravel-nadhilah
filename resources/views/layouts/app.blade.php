<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KHP Vet') — {{ config('clinic.name', 'KHP Vet') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
{{-- PERBAIKAN #3 (warna): kelas bg-slate-50 dihapus agar latar biru muda dari app.css (sesuai desain Figma) berlaku --}}
<body class="min-h-screen flex flex-col text-slate-800 antialiased">

    @include('partials.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200/70 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-1 px-4 py-4 text-xs text-slate-500 sm:flex-row">
            <span>© {{ date('Y') }} {{ config('clinic.name', 'KHP Vet') }} · {{ config('clinic.tagline', 'Sahabat sehat anabul.') }}</span>
            <span>Bantuan · 0812 3456 7890 · Senin–Sabtu, 08.00–18.00</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>