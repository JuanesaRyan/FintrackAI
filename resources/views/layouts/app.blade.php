<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'FinTrack AI' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: '#16A36A', ai: '#7651F5', ink: '#172033' } } }
        };
    </script>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-900 font-sans text-white">
    @auth
        <div class="mx-auto min-h-screen max-w-[1500px] px-3 py-3 sm:px-5 lg:px-7">
            <header class="sticky top-3 z-30 flex flex-wrap items-center gap-3 rounded-2xl border border-slate-700 bg-slate-800/95 px-4 py-3 shadow-sm backdrop-blur md:flex-nowrap">
                <a class="flex shrink-0 items-center gap-2 text-lg font-bold tracking-tight" href="{{ route('dashboard') }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-500 text-lg text-white">✦</span>
                    <span>FinTrack <span class="text-emerald-400">AI</span></span>
                </a>
                <nav class="order-3 flex w-full items-center gap-1 overflow-x-auto text-xs md:order-2 md:ml-5 md:w-auto md:flex-1">
                    @foreach([
                        ['dashboard','Dashboard','dashboard'],
                        ['transactions.index','Transaksi','transactions.*'],
                        ['categories.index','Kategori','categories.*'],
                        ['budgets.index','Anggaran','budgets.*'],
                        ['goals.index','Target Tabungan','goals.*'],
                        ['analytics','Analitik','analytics']
                    ] as [$route,$label,$active])
                        <a class="whitespace-nowrap rounded-full px-3 py-2 transition {{ request()->routeIs($active) ? 'bg-emerald-500 text-white' : 'text-slate-400 hover:bg-slate-700 hover:text-white' }}" href="{{ route($route) }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <div class="ml-auto flex items-center gap-2 text-slate-400">
                    <button class="hidden h-9 w-9 items-center justify-center rounded-full bg-slate-700 text-sm hover:bg-slate-600 sm:flex" type="button" aria-label="Cari">⌕</button>
                    <button class="hidden h-9 w-9 items-center justify-center rounded-full bg-slate-700 text-sm hover:bg-slate-600 sm:flex" type="button" aria-label="Notifikasi">♧</button>
                    <button class="hidden h-9 w-9 items-center justify-center rounded-full bg-slate-700 text-sm hover:bg-slate-600 sm:flex" type="button" aria-label="Pengaturan">⚙</button>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-violet-500/20 text-xs font-semibold text-violet-400">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="ml-1 text-xs text-slate-400 hover:text-red-500" type="submit">Keluar</button></form>
                </div>
            </header>
            <main class="py-6 md:py-8">
                @if(session('success'))<div class="mb-5 rounded-xl border border-emerald-700 bg-emerald-900/30 p-3 text-sm text-emerald-300">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="mb-5 rounded-xl border border-red-700 bg-red-900/30 p-3 text-sm text-red-300">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="mb-5 rounded-xl border border-red-700 bg-red-900/30 p-3 text-sm text-red-300"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')
            </main>
        </div>
    @else
        @yield('content')
    @endauth
    @stack('scripts')
</body>
</html>
