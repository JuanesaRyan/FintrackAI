@extends('layouts.app')
@section('title', 'Chat keuangan')
@section('content')
<div class="mx-auto flex max-w-3xl flex-col" data-enter>
    <div>
        <h1 class="font-display text-3xl font-semibold tracking-tight">Chat keuangan</h1>
        <p class="mt-2 text-sm text-fog">{{ $messages->count() }} pesan tersimpan. Tulis transaksi dengan bahasa sehari-hari.</p>
    </div>

    <div class="mt-8 max-h-[60vh] min-h-[16rem] space-y-5 overflow-y-auto pr-1" data-scroll-bottom>
        @if($messages->isEmpty())
            <div class="flex min-h-[16rem] flex-col items-center justify-center rounded-2xl border border-dashed border-paper-line text-center">
                <p class="font-display text-lg font-semibold">Belum ada percakapan</p>
                <p class="mt-1 text-sm text-fog">Contoh: beli makan siang Rp25.000</p>
            </div>
        @else
            @include('partials.chat-thread', ['messages' => $messages->sortBy('created_at')])
        @endif
    </div>

    <div class="mt-6">@include('partials.composer', ['id' => 'chat', 'placeholder' => 'Contoh: menerima gaji Rp5.000.000 hari ini'])</div>
    <p class="mt-3 text-xs text-fog">Foto JPG, PNG, atau WEBP, maksimal 10 MB. Tekan Shift + Enter untuk baris baru.</p>
</div>
@push('scripts')
<script>document.querySelectorAll('[data-scroll-bottom]').forEach(el => el.scrollTop = el.scrollHeight);</script>
@endpush
@endsection
