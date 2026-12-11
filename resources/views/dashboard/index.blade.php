@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl">
    @if($messages->isEmpty())
        <section class="flex min-h-[30rem] flex-col items-center justify-center text-center">
            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-violet-500/20 text-4xl text-violet-400 shadow-[0_8px_30px_rgba(139,92,246,.18)]">✦</div>
            <p class="mt-6 text-sm font-medium text-violet-400">Asisten keuangan pribadi</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight sm:text-5xl">Selamat {{ now()->hour < 12 ? 'pagi' : (now()->hour < 18 ? 'siang' : 'malam') }}, {{ auth()->user()->name }}</h1>
            <p class="mt-4 max-w-xl text-lg text-slate-400">Ada yang bisa saya bantu kelola hari ini?</p>
            <p class="mt-2 max-w-xl text-sm text-slate-400">Tanyakan kondisi keuanganmu atau catat transaksi menggunakan bahasa sehari-hari.</p>
        </section>
    @else
        <section class="mx-auto max-w-4xl">
            <div class="mb-8 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-violet-500/20 text-2xl text-violet-400">✦</div>
                <h1 class="mt-4 text-2xl font-semibold">Lanjutkan percakapanmu</h1>
                <p class="mt-1 text-sm text-slate-400">Saya siap membantu mengelola keuanganmu.</p>
            </div>
            <div class="space-y-5">
                @foreach($messages->sortBy('created_at') as $m)
                    <article class="flex {{ $m->status === 'failed' ? 'justify-start' : 'justify-end' }}">
                        <div class="max-w-[90%] md:max-w-[75%]">
                            <div class="rounded-2xl {{ $m->status === 'failed' ? 'bg-red-900/30 text-red-300' : 'bg-slate-700 text-white' }} px-4 py-3 shadow-sm">
                                @if($m->image_path)<img class="mb-2 max-h-56 rounded-xl object-contain" src="{{ route('chat.image', $m) }}" alt="Foto struk">@endif
                                @if($m->message)<p class="whitespace-pre-wrap text-sm">{{ $m->message }}</p>@endif
                            </div>
                            @if($m->response)<div class="mt-2 rounded-2xl border border-slate-600 bg-slate-800 px-4 py-3 text-sm text-slate-300"><p class="whitespace-pre-wrap">{{ $m->response }}</p></div>@endif
                            <p class="mt-1 px-2 text-[11px] text-slate-400">{{ $m->created_at?->format('d M Y, H:i') }} @if($m->status === 'failed')· Gagal @elseif($m->status === 'clarification')· Menunggu detail @endif</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-4xl {{ $messages->isEmpty() ? 'mt-2' : 'mt-10' }}">
        <div class="rounded-2xl border border-slate-700 bg-slate-800 p-4 shadow-sm">
            <p class="mb-3 text-sm font-medium text-slate-300">Coba tanyakan</p>
            <div class="flex flex-wrap gap-2">
                @foreach(['Berapa pengeluaran saya bulan ini?','Analisis kondisi keuangan saya.','Kategori pengeluaran terbesar?','Apakah anggaran saya hampir habis?','Catat pengeluaran hari ini.','Bagaimana kondisi saldo saya?'] as $prompt)
                    <button class="prompt-chip rounded-full border border-slate-600 px-3 py-2 text-xs text-slate-400 transition hover:border-violet-500 hover:bg-violet-500/20 hover:text-violet-400" type="button" data-prompt="{{ $prompt }}">{{ $prompt }}</button>
                @endforeach
            </div>
        </div>
        <form class="mt-4 rounded-2xl border border-violet-500/40 bg-slate-800 p-3 shadow-[0_8px_30px_rgba(118,81,245,.08)] focus-within:ring-4 focus-within:ring-violet-500/20" method="POST" action="{{ route('chat.store') }}" enctype="multipart/form-data">
            @csrf
            <textarea id="dashboard-message" class="min-h-20 w-full resize-none border-0 bg-transparent p-2 text-sm text-white placeholder-slate-400 outline-none focus:ring-0" name="message" rows="3" placeholder="Tanyakan apa saja tentang keuanganmu..."></textarea>
            <div class="flex items-center justify-between gap-3">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-slate-600 px-3 py-2 text-xs text-slate-400 hover:border-emerald-500 hover:bg-emerald-900/30">
                    <span>📎</span><span>Foto struk</span>
                    <input id="dashboard-image" class="sr-only" type="file" name="image" accept="image/jpeg,image/png,image/webp">
                </label>
                <div class="flex items-center gap-3"><span id="dashboard-image-name" class="max-w-40 truncate text-xs text-slate-400"></span><button id="dashboard-submit" class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-500 text-lg text-white hover:bg-emerald-700" type="submit" aria-label="Kirim">➤</button></div>
            </div>
        </form>
        <p class="mt-3 text-center text-xs text-slate-400">AI akan memproses pesan dan menyimpan transaksi yang berhasil dikenali.</p>
    </section>
</div>
@push('scripts')
<script>
document.querySelectorAll('.prompt-chip').forEach(function (chip) { chip.addEventListener('click', function () { const input = document.getElementById('dashboard-message'); input.value = chip.dataset.prompt; input.focus(); }); });
const dashboardForm = document.querySelector('form[action="{{ route('chat.store') }}"]');
const dashboardInput = document.getElementById('dashboard-message');
dashboardInput?.addEventListener('input', function () { this.style.height = 'auto'; this.style.height = `${this.scrollHeight}px`; });
dashboardForm?.addEventListener('submit', function () { const button = document.getElementById('dashboard-submit'); button.disabled = true; button.textContent = '…'; button.classList.add('opacity-70'); });
document.getElementById('dashboard-image')?.addEventListener('change', function () { document.getElementById('dashboard-image-name').textContent = this.files[0]?.name || ''; });
</script>
@endpush
@endsection
