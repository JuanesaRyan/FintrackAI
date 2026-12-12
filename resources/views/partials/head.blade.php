{{-- Shared design system: fonts, compiled Tailwind, components, motion. --}}
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preload" href="/fonts/bricolage-grotesque.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/geist.woff2" as="font" type="font/woff2" crossorigin>
{{-- Compiled from resources/css/app.css + tailwind.config.js via `npm run build:css`. --}}
<link rel="stylesheet" href="/css/app.css?v={{ @filemtime(public_path('css/app.css')) }}">
<script>
    // Any form with data-busy shows a spinner on its submit button while posting.
    document.addEventListener('submit', function (e) {
        if (e.target.dataset.confirm && !confirm(e.target.dataset.confirm)) { e.preventDefault(); return; }
        const btn = e.target.matches('[data-busy]') && e.target.querySelector('button[type=submit], button:not([type])');
        if (!btn) return;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner"></span><span>' + (e.target.dataset.busy || 'Memproses') + '</span>';
    });
</script>
