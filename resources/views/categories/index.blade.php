@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="mx-auto max-w-5xl" data-enter>
    <div>
        <h1 class="font-display text-4xl font-semibold tracking-tight">Kategori</h1>
        <p class="mt-2 text-sm text-fog">Cara transaksi dikelompokkan di laporan dan analitik.</p>
    </div>

    <div class="mt-10 grid gap-12 lg:grid-cols-[18rem_1fr]">
        <form class="h-fit space-y-5 lg:sticky lg:top-12" method="POST" action="{{ route('categories.store') }}" data-busy="Menyimpan">
            @csrf
            <h2 class="font-display text-lg font-semibold">Tambah kategori</h2>
            <label class="label">Nama<input class="field" name="name" value="{{ old('name') }}" placeholder="Contoh: Hobi" required></label>
            <label class="label">Tipe<select class="field" name="type"><option value="expense">Pengeluaran</option><option value="income">Pemasukan</option></select></label>
            <button class="btn btn-primary w-full" type="submit">@include('partials.icon', ['n' => 'plus', 'class' => 'btn-icon h-4 w-4', 'stroke' => 2.2])<span>Simpan kategori</span></button>
        </form>

        <div class="grid gap-10 sm:grid-cols-2">
            @foreach(['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $type => $heading)
                <section>
                    <h2 class="flex items-center gap-2 border-b border-paper-line pb-2 font-display font-semibold">
                        <span class="h-2 w-2 rounded-full {{ $type === 'income' ? 'bg-forest' : 'bg-brick' }}"></span>{{ $heading }}
                        <span class="num ml-auto text-sm font-normal text-fog">{{ $categories->where('type', $type)->count() }}</span>
                    </h2>
                    <ul>
                        @forelse($categories->where('type', $type) as $category)
                            <li class="group flex min-h-[3.25rem] items-center justify-between gap-3 border-b border-paper-line/70 py-2">
                                <span class="font-medium">{{ $category->name }}</span>
                                @if($category->user_id === auth()->id())
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" data-confirm="Hapus kategori “{{ $category->name }}”?">@csrf @method('DELETE')<button class="btn btn-danger sm:opacity-0 sm:group-hover:opacity-100 sm:focus:opacity-100" type="submit">Hapus</button></form>
                                @else
                                    <span class="text-xs text-fog-2">Bawaan</span>
                                @endif
                            </li>
                        @empty
                            <li class="py-4 text-sm text-fog">Belum ada kategori {{ strtolower($heading) }}.</li>
                        @endforelse
                    </ul>
                </section>
            @endforeach
        </div>
    </div>
</div>
@endsection
