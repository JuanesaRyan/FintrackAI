<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101B33">
    <title>@hasSection('title')@yield('title') · FinTrack AI @else FinTrack AI @endif</title>
    @include('partials.head')
    @stack('head')
</head>
<body class="min-h-screen bg-paper font-sans text-ink">
    @auth
        @php
            $nav = [
                ['dashboard', 'Asisten', 'dashboard', 'chat'],
                ['transactions.index', 'Transaksi', 'transactions.*', 'list'],
                ['categories.index', 'Kategori', 'categories.*', 'tag'],
                ['budgets.index', 'Anggaran', 'budgets.*', 'wallet'],
                ['goals.index', 'Target tabungan', 'goals.*', 'target'],
                ['analytics', 'Analitik', 'analytics', 'chart'],
            ];
            $initials = collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('');
        @endphp
        <div class="lg:flex">
            {{-- Sidebar (desktop) --}}
            <aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col bg-ink px-5 py-6 text-white lg:flex">
                <a class="flex items-center gap-3 px-2" href="{{ route('dashboard') }}">
                    @include('partials.logo')
                    <span class="font-display text-lg font-semibold tracking-tight">FinTrack</span>
                    <span class="rounded-md border border-brass-light/40 px-1.5 py-0.5 text-[10px] font-semibold text-brass-light">AI</span>
                </a>
                <nav class="mt-10 flex flex-col gap-1" aria-label="Menu utama">
                    @foreach($nav as [$route, $label, $active, $icon])
                        <a class="nav-link" href="{{ route($route) }}" @if(request()->routeIs($active)) aria-current="page" @endif>
                            @include('partials.icon', ['n' => $icon])
                            <span class="nav-label">{{ $label }}</span>
                        </a>
                    @endforeach
                </nav>
                <div class="mt-auto rounded-2xl border border-white/10 bg-white/[.03] p-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brass-light/15 font-display text-sm font-semibold text-brass-light">{{ strtoupper($initials) }}</span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-fog-2">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <form class="mt-3" method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn btn-ghost-dark w-full py-2.5 text-xs" type="submit">@include('partials.icon', ['n' => 'logout', 'class' => 'h-4 w-4'])<span>Keluar</span></button>
                    </form>
                </div>
            </aside>

            {{-- Top bar (mobile) --}}
            <header class="sticky top-0 z-30 bg-ink text-white lg:hidden">
                <div class="flex items-center justify-between px-4 py-3">
                    <a class="flex items-center gap-2" href="{{ route('dashboard') }}">@include('partials.logo')<span class="font-display font-semibold">FinTrack</span></a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-btn text-fog-2 hover:bg-white/10 hover:text-white" type="submit" aria-label="Keluar">@include('partials.icon', ['n' => 'logout'])</button></form>
                </div>
                <nav class="flex gap-1 overflow-x-auto px-3 pb-3 text-sm" aria-label="Menu utama">
                    @foreach($nav as [$route, $label, $active, $icon])
                        <a class="nav-link nav-pill shrink-0 whitespace-nowrap py-2" href="{{ route($route) }}" @if(request()->routeIs($active)) aria-current="page" @endif><span class="nav-label">{{ $label }}</span></a>
                    @endforeach
                </nav>
            </header>

            <main class="min-w-0 flex-1 px-4 py-8 sm:px-8 lg:px-12 lg:py-12">
                @if(session('success'))<div class="flash mb-6 flex items-center gap-3 rounded-xl border border-forest/20 bg-forest-soft px-4 py-3 text-sm text-forest"><span class="h-2 w-2 rounded-full bg-forest"></span>{{ session('success') }}</div>@endif
                @if(session('error'))<div class="flash mb-6 rounded-xl border border-brick/20 bg-brick-soft px-4 py-3 text-sm text-brick">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="flash mb-6 rounded-xl border border-brick/20 bg-brick-soft px-4 py-3 text-sm text-brick"><ul class="list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
                @yield('content')
            </main>
        </div>
    @else
        @yield('content')
    @endauth
    @stack('scripts')
</body>
</html>
