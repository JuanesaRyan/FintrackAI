@extends('layouts.app')
@section('title', 'Analitik')
@section('content')
@php
    $idr = fn ($v) => number_format(abs($v), 0, ',', '.');
    $net = $income - $expense;
    $max = max(1, $byCategory->max() ?? 1);
    $total = max(1, $byCategory->sum());
    $savingRate = $income > 0 ? round($net / $income * 100) : null;
@endphp
<div class="mx-auto max-w-5xl" data-enter>
    <div>
        <h1 class="font-display text-4xl font-semibold tracking-tight">Analitik</h1>
        <p class="mt-2 text-sm text-fog">Ringkasan dari seluruh transaksi yang pernah kamu catat.</p>
    </div>

    <section class="mt-10 grid gap-px overflow-hidden rounded-2xl border border-paper-line bg-paper-line sm:grid-cols-3">
        <div class="bg-paper-2 p-6"><p class="text-sm text-fog">Total pemasukan</p><p class="num mt-3 font-display text-3xl font-semibold tracking-tight text-forest"><span class="rp">Rp</span>{{ $idr($income) }}</p></div>
        <div class="bg-paper-2 p-6"><p class="text-sm text-fog">Total pengeluaran</p><p class="num mt-3 font-display text-3xl font-semibold tracking-tight text-brick"><span class="rp">Rp</span>{{ $idr($expense) }}</p></div>
        <div class="bg-ink p-6 text-white">
            <p class="text-sm text-fog-2">Arus kas bersih</p>
            <p class="num mt-3 font-display text-3xl font-semibold tracking-tight">{{ $net < 0 ? '−' : '' }}<span class="rp">Rp</span>{{ $idr($net) }}</p>
            @if(! is_null($savingRate))<p class="mt-2 text-xs text-brass-light">{{ $savingRate }}% dari pemasukan tersisa</p>@endif
        </div>
    </section>

    <div class="mt-12 grid gap-12 lg:grid-cols-[1.6fr_1fr]">
        <section>
            <h2 class="font-display text-xl font-semibold">Pengeluaran per kategori</h2>
            <ol class="mt-6 space-y-5">
                @forelse($byCategory as $name => $sum)
                    <li>
                        <div class="flex items-baseline gap-3 text-sm">
                            <span class="font-medium">{{ $name }}</span>
                            <span class="num text-xs text-fog">{{ round($sum / $total * 100) }}%</span>
                            <span class="num ml-auto font-semibold">Rp {{ $idr($sum) }}</span>
                        </div>
                        <div class="meter mt-2 h-2.5 bg-transparent"><span class="{{ $loop->first ? 'bg-ink' : 'bg-fog-2/60' }}" style="width: {{ $sum / $max * 100 }}%; animation-delay: {{ .15 + $loop->index * .06 }}s"></span></div>
                    </li>
                @empty
                    <li class="rounded-2xl border border-dashed border-paper-line px-6 py-12 text-center text-sm text-fog">Belum ada pengeluaran untuk dianalisis.</li>
                @endforelse
            </ol>
        </section>

        <aside class="h-fit rounded-2xl bg-ink p-7 text-white">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brass-light/15 text-brass-light">@include('partials.icon', ['n' => 'spark'])</span>
            <h2 class="mt-5 font-display text-xl font-semibold">Minta penjelasan</h2>
            <p class="mt-2 text-sm leading-relaxed text-fog-2">Asisten bisa membaca angka di atas dan menjelaskan pos mana yang paling bisa dihemat bulan depan.</p>
            <a class="btn btn-brass mt-6" href="{{ route('dashboard') }}"><span>Tanya asisten</span></a>
        </aside>
    </div>
</div>
@endsection
