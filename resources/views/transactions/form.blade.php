@extends('layouts.app')
@section('title', $transaction->exists ? 'Ubah transaksi' : 'Tambah transaksi')
@section('content')
<div class="mx-auto max-w-2xl" data-enter>
    <a class="link text-sm" href="{{ route('transactions.index') }}">@include('partials.icon', ['n' => 'back', 'class' => 'back-icon h-4 w-4'])Transaksi</a>
    <h1 class="mt-4 font-display text-4xl font-semibold tracking-tight">{{ $transaction->exists ? 'Ubah transaksi' : 'Tambah transaksi' }}</h1>

    <form class="mt-8 space-y-6" method="POST" action="{{ $transaction->exists ? route('transactions.update', $transaction) : route('transactions.store') }}" data-busy="Menyimpan">
        @csrf @if($transaction->exists) @method('PUT') @endif

        @php $type = old('type', $transaction->type ?? 'expense'); @endphp
        <fieldset>
            <legend class="label">Tipe</legend>
            <div class="mt-2 grid grid-cols-2 gap-1 rounded-xl bg-paper-line/60 p-1">
                @foreach(['expense' => 'Pengeluaran', 'income' => 'Pemasukan'] as $val => $lbl)
                    <label class="cursor-pointer">
                        <input class="peer sr-only" type="radio" name="type" value="{{ $val }}" @checked($type === $val)>
                        <span class="block rounded-lg py-2.5 text-center text-sm font-semibold text-fog transition peer-checked:bg-paper-2 peer-checked:text-ink peer-checked:shadow-sm peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-brass">{{ $lbl }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <label class="label">Jumlah
            <span class="relative block">
                <span class="pointer-events-none absolute left-4 top-[1.4rem] font-display text-lg text-fog">Rp</span>
                <input class="field num py-4 pl-12 font-display text-2xl font-semibold" type="number" step=".01" min=".01" name="amount" value="{{ old('amount', $transaction->amount) }}" placeholder="0" required>
            </span>
        </label>

        <label class="label">Deskripsi<input class="field" name="description" value="{{ old('description', $transaction->description) }}" placeholder="Contoh: belanja mingguan" required></label>

        <div class="grid gap-6 sm:grid-cols-2">
            <label class="label">Kategori<select class="field" name="category_id"><option value="">Tanpa kategori</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $transaction->category_id) == $c->id)>{{ $c->name }} ({{ $c->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }})</option>@endforeach</select></label>
            <label class="label">Tanggal<input class="field" type="date" name="transaction_date" value="{{ old('transaction_date', $transaction->transaction_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></label>
        </div>

        <label class="label">Catatan <span class="font-normal text-fog">(opsional)</span><textarea class="field" name="notes" rows="3">{{ old('notes', $transaction->notes) }}</textarea></label>

        <div class="flex items-center gap-3 pt-2">
            <button class="btn btn-primary px-6 py-4" type="submit"><span>Simpan transaksi</span></button>
            <a class="btn btn-ghost px-6 py-4" href="{{ route('transactions.index') }}"><span class="btn-label">Batal</span></a>
        </div>
    </form>
</div>
@endsection
