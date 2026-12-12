@extends('layouts.app')
@section('title', 'Transaksi')
@section('content')
@php $idr = fn ($v) => number_format($v, 0, ',', '.'); @endphp
<div class="mx-auto max-w-5xl" data-enter>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="font-display text-4xl font-semibold tracking-tight">Transaksi</h1>
            <p class="mt-2 text-sm text-fog">Semua pemasukan dan pengeluaran, diurutkan dari yang terbaru.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('transactions.create') }}">@include('partials.icon', ['n' => 'plus', 'class' => 'btn-icon h-4 w-4', 'stroke' => 2.2])<span>Tambah transaksi</span></a>
    </div>

    <form class="mt-8 flex flex-wrap items-end gap-3" method="GET" role="search">
        <label class="relative min-w-[14rem] flex-1">
            <span class="sr-only">Cari transaksi</span>
            <span class="pointer-events-none absolute left-3.5 top-[1.15rem] text-fog-2">@include('partials.icon', ['n' => 'search', 'class' => 'h-4 w-4'])</span>
            <input class="field pl-10" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari deskripsi">
        </label>
        <label class="w-40"><span class="sr-only">Tipe</span>
            <select class="field" name="type"><option value="">Semua tipe</option><option value="expense" @selected(($filters['type'] ?? '') === 'expense')>Pengeluaran</option><option value="income" @selected(($filters['type'] ?? '') === 'income')>Pemasukan</option></select>
        </label>
        <label class="w-44"><span class="sr-only">Sejak tanggal</span><input class="field" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></label>
        <button class="btn btn-ghost h-[46px]" type="submit"><span class="btn-label">Terapkan</span></button>
    </form>

    <div class="mt-8 space-y-8">
        @forelse($transactions->groupBy(fn ($t) => $t->transaction_date->format('Y-m-d')) as $date => $day)
            <section>
                <h2 class="flex items-baseline justify-between border-b border-paper-line pb-2 text-sm">
                    <span class="font-display font-semibold">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
                    @php $dayNet = $day->sum(fn ($t) => $t->type === 'income' ? $t->amount : -$t->amount); @endphp
                    <span class="num text-fog">{{ $dayNet < 0 ? '−' : '+' }}{{ $idr(abs($dayNet)) }}</span>
                </h2>
                <ul>
                    @foreach($day as $t)
                        <li class="group flex flex-wrap items-center gap-x-4 gap-y-1 border-b border-paper-line/70 py-4">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full {{ $t->type === 'income' ? 'bg-forest-soft text-forest' : 'bg-brick-soft text-brick' }}">@include('partials.icon', ['n' => $t->type === 'income' ? 'down' : 'up', 'class' => 'h-4 w-4', 'stroke' => 2.2])</span>
                            <a class="min-w-0 flex-1" href="{{ route('transactions.show', $t) }}">
                                <span class="block truncate font-medium transition group-hover:text-brass-dark">{{ $t->description }}</span>
                                <span class="mt-0.5 flex items-center gap-2 text-xs text-fog">{{ $t->category?->name ?? 'Tanpa kategori' }}@if($t->receipt_items)<span class="inline-flex items-center gap-1 rounded-md bg-paper px-1.5 py-0.5 text-[11px]">@include('partials.icon', ['n' => 'receipt', 'class' => 'h-3 w-3'])Struk</span>@endif</span>
                            </a>
                            <span class="num text-right font-display text-lg font-semibold {{ $t->type === 'income' ? 'text-forest' : 'text-ink' }}">{{ $t->type === 'income' ? '+' : '−' }}{{ $idr($t->amount) }}</span>
                            <div class="-mt-1 flex basis-full items-center justify-end gap-1 sm:mt-0 sm:basis-auto sm:opacity-0 sm:transition sm:group-hover:opacity-100 sm:group-focus-within:opacity-100">
                                <a class="icon-btn h-9 w-9 text-fog hover:bg-paper hover:text-ink" href="{{ route('transactions.edit', $t) }}" aria-label="Ubah {{ $t->description }}">@include('partials.icon', ['n' => 'edit', 'class' => 'h-4 w-4'])</a>
                                <form method="POST" action="{{ route('transactions.destroy', $t) }}" data-confirm="Hapus transaksi “{{ $t->description }}”? Tindakan ini tidak bisa dibatalkan.">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="rounded-2xl border border-dashed border-paper-line px-6 py-16 text-center">
                <p class="font-display text-lg font-semibold">Belum ada transaksi</p>
                <p class="mx-auto mt-1 max-w-sm text-sm text-fog">Catat lewat asisten dengan kalimat biasa, atau tambahkan satu per satu.</p>
                <div class="mt-6 flex justify-center gap-3">
                    <a class="btn btn-primary" href="{{ route('dashboard') }}"><span>Buka asisten</span></a>
                    <a class="btn btn-ghost" href="{{ route('transactions.create') }}"><span class="btn-label">Tambah manual</span></a>
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-8">{{ $transactions->links() }}</div>
</div>
@endsection
