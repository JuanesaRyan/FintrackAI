@extends('layouts.app')
@section('title', 'Catat keuangan lewat obrolan')
@section('content')
<div class="min-h-screen bg-ink text-white">
    <header class="mx-auto flex max-w-6xl items-center justify-between px-6 py-6">
        <a class="flex items-center gap-3" href="{{ route('home') }}">@include('partials.logo')<span class="font-display text-lg font-semibold">FinTrack</span></a>
        <nav class="flex items-center gap-2">
            <a class="btn btn-ghost-dark py-2.5" href="{{ route('login') }}"><span>Masuk</span></a>
        </nav>
    </header>

    <main class="mx-auto grid max-w-6xl items-center gap-14 px-6 pb-20 pt-10 lg:grid-cols-[1.05fr_1fr] lg:pt-16">
        <section data-enter>
            <h1 class="font-display text-[2.6rem] font-semibold leading-[1.02] tracking-[-0.03em] sm:text-6xl">Ketik pengeluaranmu. Bukunya kami yang rapikan.</h1>
            <p class="mt-6 max-w-[34rem] text-lg leading-relaxed text-fog-2">FinTrack AI mencatat transaksi dari obrolan biasa atau foto struk, lalu menyusunnya jadi laporan yang bisa kamu baca dalam sekali lihat.</p>
            <div class="mt-9 flex flex-wrap items-center gap-3">
                <a class="btn btn-brass px-6 py-4 text-base" href="{{ route('register') }}"><span>Buat akun gratis</span></a>
                <a class="btn btn-ghost-dark px-6 py-4 text-base" href="{{ route('login') }}"><span>Saya sudah punya akun</span></a>
            </div>
        </section>

        {{-- Demo: one sentence becomes one ledger entry --}}
        <section class="relative" aria-label="Contoh cara kerja">
            <div class="rounded-[28px] border border-white/10 bg-ink-2 p-5 shadow-[0_40px_80px_-40px_rgba(0,0,0,.8)] sm:p-7">
                <div class="ml-auto w-fit max-w-[85%] rounded-2xl rounded-br-md bg-white/[.07] px-4 py-3 text-[15px]">
                    <span id="demo-typed"></span><span class="ml-0.5 inline-block h-4 w-[2px] translate-y-0.5 animate-pulse bg-brass-light"></span>
                </div>
                <div id="demo-reply" class="mt-4 max-w-[85%] translate-y-2 rounded-2xl rounded-bl-md border border-brass-light/25 bg-brass-light/[.07] px-4 py-3 text-[15px] text-white/90 opacity-0 transition duration-500">
                    Tercatat sebagai <strong class="font-semibold text-brass-light">Makanan &amp; Minuman</strong>, hari ini.
                </div>

                <div class="mt-7 rounded-2xl bg-paper-2 text-ink">
                    <div class="flex items-center justify-between px-5 pb-2 pt-5">
                        <p class="font-display text-sm font-semibold">Buku kas, Desember</p>
                        <p class="text-xs text-fog">Saldo <span class="num font-semibold text-ink">Rp 4.212.000</span></p>
                    </div>
                    <ul class="px-5 pb-5 text-sm">
                        <li id="demo-row" class="flex items-baseline gap-2 overflow-hidden py-2 opacity-0 transition-all duration-700" style="max-height:0">
                            <span class="font-medium">Kopi susu</span><span class="leader"></span><span class="num font-semibold text-brick">−28.000</span>
                        </li>
                        <li class="flex items-baseline gap-2 py-2"><span>Gaji Desember</span><span class="leader"></span><span class="num font-semibold text-forest">+5.500.000</span></li>
                        <li class="flex items-baseline gap-2 py-2"><span>Token listrik</span><span class="leader"></span><span class="num font-semibold text-brick">−200.000</span></li>
                        <li class="flex items-baseline gap-2 py-2"><span>Belanja mingguan</span><span class="leader"></span><span class="num font-semibold text-brick">−412.500</span></li>
                    </ul>
                    <div class="receipt-edge rotate-180"></div>
                </div>
            </div>
        </section>
    </main>

    <section class="border-t border-white/10">
        <div class="mx-auto grid max-w-6xl gap-10 px-6 py-14 sm:grid-cols-3">
            <div><h2 class="font-display text-lg font-semibold">Catat lewat chat</h2><p class="mt-2 text-sm leading-relaxed text-fog-2">"Bayar parkir 5rb" cukup. Nominal, kategori, dan tanggal dikenali otomatis.</p></div>
            <div><h2 class="font-display text-lg font-semibold">Foto struk</h2><p class="mt-2 text-sm leading-relaxed text-fog-2">Kirim foto struk belanja, setiap item ikut tersimpan lengkap dengan harganya.</p></div>
            <div><h2 class="font-display text-lg font-semibold">Anggaran dan target</h2><p class="mt-2 text-sm leading-relaxed text-fog-2">Tetapkan batas bulanan dan pantau tabungan untuk tujuan yang sedang kamu kejar.</p></div>
        </div>
    </section>
</div>
@push('scripts')
<script>
(function () {
    const text = 'Beli kopi susu 28rb';
    const typed = document.getElementById('demo-typed');
    const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const reveal = () => {
        const reply = document.getElementById('demo-reply');
        reply.classList.remove('opacity-0', 'translate-y-2');
        setTimeout(() => { const row = document.getElementById('demo-row'); row.style.maxHeight = '3rem'; row.classList.remove('opacity-0'); row.classList.add('bg-brass-light/20', 'rounded-md', '-mx-2', 'px-2'); setTimeout(() => row.classList.remove('bg-brass-light/20'), 1400); }, 500);
    };
    if (reduce) { typed.textContent = text; reveal(); return; }
    let i = 0;
    setTimeout(function tick() { typed.textContent = text.slice(0, ++i); if (i < text.length) setTimeout(tick, 55 + Math.random() * 60); else setTimeout(reveal, 450); }, 700);
})();
</script>
@endpush
@endsection
