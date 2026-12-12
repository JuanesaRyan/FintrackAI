@extends('layouts.app')
@section('title', $transaction->description)
@section('content')
@php $idr = fn ($v) => number_format($v, 0, ',', '.'); $income = $transaction->type === 'income'; @endphp
<div class="mx-auto max-w-xl" data-enter>
    <div class="flex items-center justify-between">
        <a class="link text-sm" href="{{ route('transactions.index') }}">@include('partials.icon', ['n' => 'back', 'class' => 'back-icon h-4 w-4'])Transaksi</a>
        <a class="btn btn-ghost py-2.5" href="{{ route('transactions.edit', $transaction) }}">@include('partials.icon', ['n' => 'edit', 'class' => 'h-4 w-4'])<span class="btn-label">Ubah</span></a>
    </div>

    {{-- Printed as a receipt --}}
    <article class="mt-8 drop-shadow-[0_24px_30px_rgba(16,27,51,.12)]">
        <div class="rounded-t-2xl bg-paper-2 px-7 pb-6 pt-8">
            <p class="text-center text-xs text-fog">{{ $transaction->transaction_date->translatedFormat('l, d F Y') }}</p>
            <h1 class="mt-2 text-center font-display text-2xl font-semibold tracking-tight">{{ $transaction->description }}</h1>
            <p class="mt-1 text-center text-sm text-fog">{{ $transaction->category?->name ?? 'Tanpa kategori' }}</p>

            @if($transaction->receipt_items)
                <ul class="mt-7 border-t border-dashed border-paper-line pt-4 text-sm">
                    @foreach($transaction->receipt_items as $item)
                        @php $qty = $item['quantity'] ?? 1; $price = $item['price'] ?? 0; @endphp
                        <li class="py-2">
                            <div class="flex items-baseline gap-2"><span class="font-medium">{{ $item['name'] }}</span><span class="leader"></span><span class="num font-semibold">{{ $idr($price * $qty) }}</span></div>
                            <p class="num text-xs text-fog">{{ $qty }} × {{ $idr($price) }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif

            <div class="mt-5 flex items-baseline justify-between border-t-2 border-ink pt-4">
                <span class="text-sm font-semibold">{{ $income ? 'Pemasukan' : 'Total' }}</span>
                <span class="num font-display text-3xl font-semibold {{ $income ? 'text-forest' : '' }}"><span class="rp">Rp</span>{{ $idr($transaction->amount) }}</span>
            </div>

            @if($transaction->notes)
                <p class="mt-6 rounded-xl bg-paper px-4 py-3 text-sm text-fog">{{ $transaction->notes }}</p>
            @elseif(! $transaction->receipt_items)
                <p class="mt-6 text-center text-xs text-fog">Kirim foto struk lewat asisten untuk menyimpan rincian item.</p>
            @endif
        </div>
        <div class="receipt-edge rotate-180"></div>
    </article>
</div>
@endsection
