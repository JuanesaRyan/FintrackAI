@extends('layouts.app')
@section('title', 'Asisten')
@section('content')
@php
    $idr = fn ($v) => number_format(abs($v), 0, ',', '.');
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'pagi' : ($hour < 15 ? 'siang' : ($hour < 18 ? 'sore' : 'malam'));
    $monthName = \Carbon\Carbon::parse($from)->translatedFormat('F Y');
@endphp
<div class="mx-auto max-w-6xl" data-enter>
    {{-- Balance: the one big number on the page --}}
    <section class="flex flex-wrap items-end justify-between gap-8 border-b border-paper-line pb-10">
        <div>
            <p class="text-sm text-fog">Selamat {{ $greeting }}, {{ auth()->user()->name }}. Saldo kamu saat ini</p>
            <p class="num mt-3 font-display text-5xl font-semibold tracking-[-0.035em] sm:text-7xl {{ $balance < 0 ? 'text-brick' : '' }}">{{ $balance < 0 ? '−' : '' }}<span class="rp">Rp</span>{{ $idr($balance) }}</p>
        </div>
        <div class="w-full max-w-sm text-sm">
            <h2 class="mb-2 font-display font-semibold">{{ $monthName }}</h2>
            <dl>
            <div class="flex items-baseline gap-2 py-1.5"><dt class="text-fog">Pemasukan</dt><span class="leader"></span><dd class="num font-semibold text-forest">+{{ $idr($income) }}</dd></div>
            <div class="flex items-baseline gap-2 py-1.5"><dt class="text-fog">Pengeluaran</dt><span class="leader"></span><dd class="num font-semibold text-brick">−{{ $idr($expense) }}</dd></div>
            <div class="flex items-baseline gap-2 border-t border-paper-line py-1.5 pt-2"><dt class="font-medium">Selisih</dt><span class="leader"></span><dd class="num font-semibold">{{ $net < 0 ? '−' : '+' }}{{ $idr($net) }}</dd></div>
            </dl>
        </div>
    </section>

    <div class="mt-10 grid gap-10 lg:grid-cols-[1.7fr_1fr]">
        {{-- Assistant --}}
        <section aria-labelledby="assistant-title">
            <h1 id="assistant-title" class="font-display text-2xl font-semibold tracking-tight">{{ $messages->isEmpty() ? 'Mau catat apa hari ini?' : 'Percakapan terakhir' }}</h1>
            <p class="mt-1 text-sm text-fog">Tulis seperti chat biasa. Transaksi yang dikenali langsung masuk ke buku kas.</p>

            @if($messages->isNotEmpty())
                <div class="mt-6 max-h-[28rem] space-y-5 overflow-y-auto pr-1" data-scroll-bottom>
                    @include('partials.chat-thread', ['messages' => $messages->sortBy('created_at')])
                </div>
            @endif

            <div class="mt-6">@include('partials.composer', ['id' => 'dash'])</div>

            <div class="mt-4 flex flex-wrap gap-2">
                @foreach(['Berapa pengeluaran saya bulan ini?', 'Kategori pengeluaran terbesar?', 'Apakah anggaran saya hampir habis?', 'Analisis kondisi keuangan saya'] as $prompt)
                    <button class="chip" type="button" data-prompt="{{ $prompt }}">{{ $prompt }}</button>
                @endforeach
            </div>
        </section>

        {{-- Side ledger --}}
        <aside class="space-y-10">
            <section>
                <div class="flex items-baseline justify-between">
                    <h2 class="font-display text-lg font-semibold">Transaksi bulan ini</h2>
                    <a class="link text-sm" href="{{ route('transactions.index') }}">Lihat semua</a>
                </div>
                <ul class="mt-4 rounded-2xl border border-paper-line bg-paper-2 px-5 py-3 text-sm">
                    @forelse($transactions as $t)
                        <li>
                            <a class="group flex items-baseline gap-2 py-2.5" href="{{ route('transactions.show', $t) }}">
                                <span class="min-w-0 truncate font-medium transition group-hover:text-brass-dark">{{ $t->description }}</span>
                                <span class="leader"></span>
                                <span class="num shrink-0 font-semibold {{ $t->type === 'income' ? 'text-forest' : 'text-brick' }}">{{ $t->type === 'income' ? '+' : '−' }}{{ $idr($t->amount) }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="py-6 text-center text-fog">Belum ada transaksi bulan ini. Coba ketik "gaji 5 juta" di kolom chat.</li>
                    @endforelse
                </ul>
            </section>

            <section>
                <div class="flex items-baseline justify-between">
                    <h2 class="font-display text-lg font-semibold">Target tabungan</h2>
                    <a class="link text-sm" href="{{ route('goals.index') }}">Kelola</a>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse($goals as $goal)
                        <div>
                            <div class="flex items-baseline justify-between text-sm"><span class="font-medium">{{ $goal->name }}</span><span class="num text-fog">{{ number_format($goal->progress, 0) }}%</span></div>
                            <div class="meter mt-2"><span class="bg-brass" style="width: {{ min(100, $goal->progress) }}%"></span></div>
                        </div>
                    @empty
                        <p class="text-sm text-fog">Belum ada target. <a class="link" href="{{ route('goals.index') }}">Buat target pertama</a></p>
                    @endforelse
                </div>
            </section>

            @if($budgets->isNotEmpty())
            <section>
                <div class="flex items-baseline justify-between">
                    <h2 class="font-display text-lg font-semibold">Anggaran</h2>
                    <a class="link text-sm" href="{{ route('budgets.index') }}">Kelola</a>
                </div>
                <div class="mt-4 space-y-4">
                    @foreach($budgets as $budget)
                        <div>
                            <div class="flex items-baseline justify-between text-sm"><span class="font-medium">{{ $budget->name }}</span><span class="num {{ $budget->usage > 100 ? 'text-brick' : 'text-fog' }}">{{ $budget->usage }}%</span></div>
                            <div class="meter mt-2"><span class="{{ $budget->usage > 100 ? 'bg-brick' : 'bg-forest' }}" style="width: {{ min(100, $budget->usage) }}%"></span></div>
                        </div>
                    @endforeach
                </div>
            </section>
            @endif
        </aside>
    </div>
</div>
@push('scripts')
<script>document.querySelectorAll('[data-scroll-bottom]').forEach(el => el.scrollTop = el.scrollHeight);</script>
@endpush
@endsection
