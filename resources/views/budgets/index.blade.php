@extends('layouts.app')
@section('title', 'Anggaran')
@section('content')
@php $periods = ['monthly' => 'Bulanan', 'weekly' => 'Mingguan', 'yearly' => 'Tahunan']; @endphp
<div class="mx-auto max-w-5xl" data-enter>
    <div>
        <h1 class="font-display text-4xl font-semibold tracking-tight">Anggaran</h1>
        <p class="mt-2 text-sm text-fog">Batas pengeluaran yang ingin kamu jaga untuk tiap periode.</p>
    </div>

    <div class="mt-10 grid gap-12 lg:grid-cols-[18rem_1fr]">
        <form class="h-fit space-y-5 lg:sticky lg:top-12" method="POST" action="{{ route('budgets.store') }}" data-busy="Menyimpan">
            @csrf
            <h2 class="font-display text-lg font-semibold">Buat anggaran</h2>
            <label class="label">Nama<input class="field" name="name" placeholder="Contoh: Makan bulanan" required></label>
            <label class="label">Batas nominal<input class="field num" name="amount" type="number" min=".01" step=".01" placeholder="1500000" required></label>
            <div class="grid grid-cols-2 gap-3">
                <label class="label">Periode<select class="field" name="period">@foreach($periods as $v => $l)<option value="{{ $v }}">{{ $l }}</option>@endforeach</select></label>
                <label class="label">Mulai<input class="field" name="start_date" type="date" value="{{ now()->format('Y-m-d') }}" required></label>
            </div>
            <label class="label">Kategori<select class="field" name="category_id"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
            <button class="btn btn-primary w-full" type="submit">@include('partials.icon', ['n' => 'plus', 'class' => 'btn-icon h-4 w-4', 'stroke' => 2.2])<span>Simpan anggaran</span></button>
        </form>

        <div>
            @forelse($budgets as $budget)
                @php $over = $budget->usage > 100; @endphp
                <div class="border-b border-paper-line py-6 first:pt-0">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 class="font-display text-xl font-semibold">{{ $budget->name }}</h2>
                        <p class="mt-1 text-sm text-fog">{{ $budget->category?->name ?? 'Semua kategori' }}, {{ strtolower($periods[$budget->period] ?? $budget->period) }} sejak {{ $budget->start_date?->translatedFormat('d M Y') }}</p>
                    </div>
                    <p class="num font-display text-3xl font-semibold tracking-tight"><span class="rp">Rp</span>{{ number_format($budget->amount, 0, ',', '.') }}</p>
                </div>
                <div class="meter mt-4"><span class="{{ $over ? 'bg-brick' : 'bg-forest' }}" style="width: {{ min(100, $budget->usage) }}%"></span></div>
                <p class="mt-2 flex justify-between text-sm"><span class="text-fog">Terpakai periode ini: <span class="num font-medium text-ink">Rp{{ number_format($budget->spent, 0, ',', '.') }}</span></span><span class="num font-medium {{ $over ? 'text-brick' : 'text-fog' }}">{{ $budget->usage }}%{{ $over ? ', lewat batas' : '' }}</span></p>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed border-paper-line px-6 py-16 text-center">
                    <p class="font-display text-lg font-semibold">Belum ada anggaran</p>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-fog">Mulai dari pos yang paling sering bocor, misalnya makan di luar atau belanja online.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
