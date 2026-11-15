@extends('layouts.app')
@section('title', 'Masuk')

@section('content')
<div class="mx-auto grid max-w-5xl items-center gap-10 px-4 py-12 md:grid-cols-2">
    <div class="hidden md:block">
        <h1 class="text-3xl font-extrabold leading-tight text-slate-900">Senang melihat Anda kembali.</h1>
        <p class="mt-2 text-sm text-slate-600">Tinjau jadwal kunjungan, lihat status booking, dan lanjutkan merawat anabul Anda.</p>
        <div class="mt-6 aspect-[360/220] max-w-sm rounded-3xl bg-white p-4 shadow-sm">@include('partials.pets-illustration')</div>
    </div>

    <div class="card p-6">
        <h2 class="text-lg font-bold text-slate-900">Masuk ke {{ config('clinic.name') }}</h2>
        <p class="mb-4 text-xs text-slate-500">Gunakan email dan kata sandi akun Anda.</p>

        @include('partials.flash')

        <form method="POST" action="{{ route('login.store') }}" class="space-y-3">
            @csrf
            <div>
                <label class="label" for="email">Alamat email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="input @error('email') input-error @enderror" placeholder="nama@email.com" required autofocus>
                @error('email')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="label" for="password">Kata sandi</label>
                <input id="password" type="password" name="password" class="input" placeholder="Kata sandi" required>
            </div>
            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300"> Ingat saya
            </label>
            <button class="btn btn-primary btn-block">Masuk →</button>
        </form>

        <p class="mt-4 text-center text-xs text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:underline">Daftar</a></p>
    </div>
</div>
@endsection
