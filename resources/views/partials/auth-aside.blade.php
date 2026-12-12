<aside class="relative hidden flex-col justify-between overflow-hidden bg-ink p-12 text-white lg:flex">
    <a class="flex items-center gap-3" href="{{ route('home') }}">@include('partials.logo')<span class="font-display text-lg font-semibold">FinTrack</span></a>
    <div class="max-w-sm">
        <p class="font-display text-3xl font-semibold leading-tight tracking-tight">{{ $line }}</p>
        <div class="mt-10 rounded-2xl bg-paper-2 p-5 text-sm text-ink">
            <div class="flex items-baseline gap-2 py-1.5"><span>Makan siang</span><span class="leader"></span><span class="num font-semibold text-brick">−25.000</span></div>
            <div class="flex items-baseline gap-2 py-1.5"><span>Transfer dari Ibu</span><span class="leader"></span><span class="num font-semibold text-forest">+750.000</span></div>
            <div class="flex items-baseline gap-2 py-1.5"><span>Ojek ke kantor</span><span class="leader"></span><span class="num font-semibold text-brick">−18.000</span></div>
        </div>
    </div>
    <p class="text-xs text-fog-2">Data transaksimu hanya bisa dilihat oleh akunmu sendiri.</p>
</aside>
