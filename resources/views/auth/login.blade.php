<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk - FinTrack AI</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-slate-900">
        <div class="mx-auto max-w-md px-5 py-16">
            <div class="rounded-xl border border-slate-700 bg-slate-800 p-8 shadow">
                <h1 class="text-2xl font-bold text-white">Masuk ke FinTrack AI</h1>
                @if ($errors->any())
                    <div class="mt-4 rounded border border-red-700 bg-red-900/30 p-3 text-sm text-red-300">
                        <ul class="list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="mt-6 space-y-4" method="POST">
                    @csrf
                    <label class="block text-sm text-slate-300">
                        Email
                        <input class="mt-1 w-full rounded border border-slate-600 bg-slate-700 p-2 text-white placeholder-slate-400" type="email" name="email" value="{{ old('email') }}" required>
                    </label>
                    <label class="block text-sm text-slate-300">
                        Password
                        <input class="mt-1 w-full rounded border border-slate-600 bg-slate-700 p-2 text-white placeholder-slate-400" type="password" name="password" required>
                    </label>
                    <button class="w-full rounded bg-emerald-500 hover:bg-emerald-600 p-2 font-semibold text-white">Masuk</button>
                </form>
                <p class="mt-5 text-sm text-slate-400">
                    Belum punya akun?
                    <a class="text-emerald-400" href="{{ route('register') }}">Daftar</a>
                </p>
            </div>
        </div>
    </body>
</html>
