@extends('layouts.app')
@section('title', 'Target tabungan')
@section('content')
@php $idr = fn ($v) => number_format($v, 0, ',', '.'); @endphp
<div class="mx-auto max-w-5xl" data-enter>
    <div>
        <h1 class="font-display text-4xl font-semibold tracking-tight">Target tabungan</h1>
        <p class="mt-2 text-sm text-fog">Hal-hal yang sedang kamu kumpulkan uangnya.</p>
    </div>

    <div class="mt-10 grid gap-12 lg:grid-cols-[18rem_1fr]">
        <form class="h-fit space-y-5 lg:sticky lg:top-12" method="POST" action="{{ route('goals.store') }}" data-busy="Menyimpan">
            @csrf
            <h2 class="font-display text-lg font-semibold">Target baru</h2>
            <label class="label">Nama<input class="field" name="name" placeholder="Contoh: Dana liburan" required></label>
            <label class="label">Target nominal<input class="field num" name="target_amount" type="number" min=".01" step=".01" placeholder="10000000" required></label>
            <label class="label">Sudah terkumpul <span class="font-normal text-fog">(opsional)</span><input class="field num" name="current_amount" type="number" min="0" step=".01" placeholder="0"></label>
            <label class="label">Tenggat <span class="font-normal text-fog">(opsional)</span><input class="field" name="target_date" type="date"></label>
            <button class="btn btn-primary w-full" type="submit">@include('partials.icon', ['n' => 'plus', 'class' => 'btn-icon h-4 w-4', 'stroke' => 2.2])<span>Simpan target</span></button>
        </form>

        <div class="space-y-4">
            @forelse($goals as $goal)
                @php $left = max(0, $goal->target_amount - $goal->current_amount); $done = $goal->progress >= 100; @endphp
                <article class="rounded-2xl border border-paper-line bg-paper-2 p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="font-display text-xl font-semibold">{{ $goal->name }}</h2>
                            <p class="mt-1 text-sm text-fog">
                                @if($done) Sudah tercapai.
                                @else Kurang <span class="num font-medium text-ink">Rp {{ $idr($left) }}</span>@if($goal->target_date), tenggat {{ $goal->target_date->translatedFormat('d M Y') }}@endif.
                                @endif
                            </p>
                        </div>
                        <p class="num font-display text-4xl font-semibold tracking-tight {{ $done ? 'text-forest' : 'text-brass-dark' }}">{{ number_format($goal->progress, 0) }}<span class="text-xl">%</span></p>
                    </div>
                    <div class="meter mt-5 h-2"><span class="{{ $done ? 'bg-forest' : 'bg-brass' }}" style="width: {{ $goal->progress }}%"></span></div>
                    <p class="num mt-2 flex justify-between text-xs text-fog"><span>Rp {{ $idr($goal->current_amount) }}</span><span>Rp {{ $idr($goal->target_amount) }}</span></p>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-paper-line px-6 py-16 text-center">
                    <p class="font-display text-lg font-semibold">Belum ada target</p>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-fog">Dana darurat biasanya jadi target pertama yang paling berguna.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
