@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="grid min-h-screen lg:grid-cols-[1fr_1.1fr]">
    @include('partials.auth-aside', ['line' => 'Selamat datang kembali. Bukumu sudah menunggu.'])
    <main class="flex items-center justify-center px-6 py-16">
        <div class="w-full max-w-sm" data-enter>
            <a class="mb-10 flex items-center gap-3 lg:hidden" href="{{ route('home') }}">@include('partials.logo', ['class' => 'h-9 w-auto text-ink'])<span class="font-display text-lg font-semibold">FinTrack</span></a>
            <h1 class="font-display text-3xl font-semibold tracking-tight">Masuk</h1>
            <p class="mt-2 text-sm text-fog">Gunakan email yang kamu daftarkan.</p>
            @if ($errors->any())
                <div class="flash mt-6 rounded-xl border border-brick/20 bg-brick-soft px-4 py-3 text-sm text-brick">@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
            @endif
            <form class="mt-8 space-y-5" method="POST" data-busy="Memeriksa">
                @csrf
                <label class="label">Email<input class="field" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus></label>
                <label class="label">Password<input class="field" type="password" name="password" autocomplete="current-password" required></label>
                <button class="btn btn-primary w-full py-4" type="submit"><span>Masuk</span>@include('partials.icon', ['n' => 'arrow', 'class' => 'btn-icon h-4 w-4'])</button>
            </form>
            <p class="mt-8 text-sm text-fog">Belum punya akun? <a class="link" href="{{ route('register') }}">Daftar</a></p>
        </div>
    </main>
</div>
@endsection
