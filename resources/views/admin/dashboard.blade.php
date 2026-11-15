@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8">
    @include('partials.flash')
    <h1 class="text-2xl font-bold text-slate-900">Dashboard Admin</h1>
    <p class="text-sm text-slate-500">Ringkasan aktivitas klinik hari ini.</p>

    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Menunggu konfirmasi', $stats['pending'], 'bg-amber-50', '⏳'],
            ['Kunjungan hari ini', $stats['today'], 'bg-blue-50', '📅'],
            ['Kunjungan selesai', $stats['completed'], 'bg-emerald-50', '✅'],
            ['Pemilik terdaftar', $stats['owners'], 'bg-violet-50', '👥'],
        ] as [$label, $value, $bg, $icon])
            <div class="card flex items-start justify-between">
                <div><p class="text-xs text-slate-500">{{ $label }}</p><p class="mt-1 text-3xl font-bold text-slate-900">{{ $value }}</p></div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg {{ $bg }}">{{ $icon }}</span>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-2">
        <div class="card">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-800">Perlu ditinjau</h2>
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" class="text-xs font-medium text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($pending as $b)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $b->pet->name }} <span class="font-normal text-slate-400">· {{ $b->owner->name }}</span></p>
                            <p class="text-xs text-slate-500">{{ $b->doctor->name }} · {{ $b->booking_date->locale('id')->translatedFormat('j M Y') }}, {{ $b->time_label }}</p>
                        </div>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline">Tinjau</a>
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">Tidak ada booking yang menunggu. 🎉</li>
                @endforelse
            </ul>
        </div>

        <div class="card">
            <h2 class="text-sm font-bold text-slate-800">Jadwal hari ini</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($today as $b)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">{{ $b->time_label }} · {{ $b->pet->name }}</p>
                            <p class="text-xs text-slate-500">{{ $b->doctor->name }} · Antrian {{ $b->queue_number }}</p>
                        </div>
                        <a href="{{ route('admin.bookings.show', $b) }}" class="btn btn-outline">Buka</a>
                    </li>
                @empty
                    <li class="py-4 text-sm text-slate-500">Belum ada kunjungan disetujui untuk hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
