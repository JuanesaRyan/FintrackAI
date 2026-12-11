@extends('layouts.app')

@section('content')
<div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-4xl flex-col">
    <div class="mb-5">
        <h1 class="text-3xl font-bold">AI Finance Chat</h1>
        <p class="mt-2 text-slate-400">Tulis transaksi dengan bahasa natural.</p>
    </div>

    <section class="flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl bg-slate-800 shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-700 px-5 py-4">
            <div>
                <h2 class="font-semibold text-white">Percakapan</h2>
                <p class="text-xs text-slate-400">{{ $messages->count() }} pesan tersimpan</p>
            </div>
            <span class="flex items-center gap-2 text-xs text-emerald-400">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Gemini aktif
            </span>
        </div>

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto bg-slate-900/50 p-4 md:p-6">
            @forelse($messages as $m)
                <article class="flex {{ $m->status === 'failed' ? 'justify-start' : 'justify-end' }}">
                    <div class="max-w-[90%] md:max-w-[75%]">
                        <div class="rounded-2xl {{ $m->status === 'failed' ? 'bg-red-900/30 text-red-300' : 'bg-slate-700 text-white' }} px-4 py-3 shadow-sm">
                            @if($m->image_path)
                                <img class="mb-2 max-h-64 rounded-xl object-contain" src="{{ route('chat.image', $m) }}" alt="Foto struk yang dikirim">
                            @endif
                            @if($m->message)
                                <p class="whitespace-pre-wrap break-words text-sm">{{ $m->message }}</p>
                            @endif
                        </div>
                        @if($m->response)
                            <div class="mt-2 rounded-2xl bg-slate-600 px-4 py-3 text-sm text-slate-200 shadow-sm">
                                <p class="whitespace-pre-wrap break-words">{{ $m->response }}</p>
                            </div>
                        @endif
                        <p class="mt-1 px-2 text-[11px] text-slate-400">
                            {{ $m->created_at?->format('d M Y, H:i') }}
                            @if($m->status === 'failed')
                                · Gagal
                            @elseif($m->status === 'clarification')
                                · Menunggu detail
                            @endif
                        </p>
                    </div>
                </article>
            @empty
                <div class="flex h-full min-h-48 items-center justify-center text-center">
                    <div>
                        <p class="font-medium text-slate-300">Belum ada percakapan.</p>
                        <p class="mt-1 text-sm text-slate-400">Contoh: Beli makan siang Rp25.000</p>
                    </div>
                </div>
            @endforelse
        </div>

        <form class="border-t border-slate-700 bg-slate-800 p-4" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex items-end gap-3">
                <div class="flex-1">
                    <textarea class="min-h-12 w-full resize-none rounded-xl border border-slate-600 bg-slate-700 p-3 text-sm text-white outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20" name="message" rows="2" placeholder="Contoh: menerima gaji Rp5.000.000 hari ini"></textarea>
                    <label class="mt-2 inline-flex cursor-pointer items-center gap-2 text-xs text-slate-500 hover:text-emerald-600">
                        <span class="rounded-lg border border-slate-600 px-3 py-2">📷 Kirim foto struk</span>
                        <input class="sr-only" type="file" name="image" accept="image/jpeg,image/png,image/webp" onchange="document.getElementById('image-name').textContent = this.files[0]?.name || ''">
                    </label>
                    <span id="image-name" class="ml-2 text-xs text-slate-400"></span>
                </div>
                <button class="rounded-xl bg-emerald-500 px-5 py-3 text-sm font-medium text-white transition hover:bg-emerald-600" type="submit">Kirim</button>
            </div>
            <p class="mt-2 text-xs text-slate-400">Transaksi yang berhasil diproses akan masuk otomatis ke dashboard. Foto JPG, PNG, atau WEBP maksimal 10 MB.</p>
        </form>
    </section>
</div>
@endsection
