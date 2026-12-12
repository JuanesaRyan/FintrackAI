{{-- Shared design system: fonts, Tailwind tokens, components, motion. --}}
<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Geist:wght@400..700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    ink: { DEFAULT: '#101B33', 2: '#18264A', 3: '#24345E' },
                    paper: { DEFAULT: '#F4F5F7', 2: '#FFFFFF', line: '#E2E5EC' },
                    brass: { DEFAULT: '#B8892B', light: '#E2C27A', dark: '#8C6518' },
                    forest: { DEFAULT: '#2F7A5B', soft: '#E3F0EA' },
                    brick: { DEFAULT: '#B4483A', soft: '#F6E4E1' },
                    fog: { DEFAULT: '#6B7489', 2: '#9AA1B2' },
                },
                fontFamily: {
                    display: ['"Bricolage Grotesque"', 'system-ui', 'sans-serif'],
                    sans: ['Geist', 'system-ui', 'sans-serif'],
                },
            },
        },
    };
</script>
<style>
    :root { --ease-out: cubic-bezier(.22, 1, .36, 1); --ease-spring: cubic-bezier(.34, 1.56, .64, 1); }
    html { -webkit-font-smoothing: antialiased; }
    .num { font-variant-numeric: tabular-nums; font-feature-settings: "tnum"; }
    .rp { font-size: .55em; font-weight: 500; vertical-align: .55em; margin-right: .15em; letter-spacing: 0; color: inherit; opacity: .6; }
    h1, h2, h3 { text-wrap: balance; }
    p { text-wrap: pretty; }

    /* ---------- Buttons: each role moves differently ---------- */
    .btn { position: relative; display: inline-flex; align-items: center; justify-content: center; gap: .5rem; border-radius: .75rem; padding: .75rem 1.15rem; font-size: .875rem; font-weight: 600; line-height: 1; isolation: isolate; overflow: hidden; cursor: pointer; user-select: none;
        transition: transform .18s var(--ease-out), box-shadow .25s var(--ease-out), color .25s, background-color .25s, border-color .25s; }
    .btn:active { transform: scale(.96); }
    .btn:focus-visible, .icon-btn:focus-visible, .chip:focus-visible, .nav-link:focus-visible, .link:focus-visible { outline: 2px solid #B8892B; outline-offset: 3px; }
    .btn[disabled] { opacity: .6; pointer-events: none; }

    /* Primary: brass fill sweeps in from the left */
    .btn-primary { background: #101B33; color: #fff; box-shadow: 0 1px 0 rgba(255,255,255,.08) inset, 0 6px 16px -8px rgba(16,27,51,.55); }
    .btn-primary::before { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(100deg, #B8892B, #D4A84A); transform: scaleX(0); transform-origin: left; transition: transform .45s var(--ease-out); }
    .btn-primary:hover::before { transform: scaleX(1); }
    .btn-primary:hover { color: #101B33; box-shadow: 0 10px 24px -10px rgba(184,137,43,.7); }
    .btn-primary .btn-icon { transition: transform .35s var(--ease-spring); }
    .btn-primary:hover .btn-icon { transform: translateX(3px) rotate(-8deg); }

    /* Brass: used on dark surfaces, shine passes across */
    .btn-brass { background: #B8892B; color: #101B33; }
    .btn-brass::after { content: ""; position: absolute; top: 0; bottom: 0; left: -60%; width: 40%; background: linear-gradient(100deg, transparent, rgba(255,255,255,.55), transparent); transform: skewX(-20deg); transition: left .6s var(--ease-out); }
    .btn-brass:hover::after { left: 130%; }
    .btn-brass:hover { background: #C99A3A; box-shadow: 0 10px 26px -10px rgba(226,194,122,.8); }

    /* Ghost: border tightens and the label nudges */
    .btn-ghost { background: transparent; color: #101B33; border: 1px solid #D3D8E2; }
    .btn-ghost:hover { border-color: #101B33; background: #fff; box-shadow: 0 0 0 3px rgba(16,27,51,.06); }
    .btn-ghost .btn-label { transition: transform .3s var(--ease-out); }
    .btn-ghost:hover .btn-label { transform: translateY(-1px); }
    .btn-ghost-dark { background: transparent; color: #fff; border: 1px solid rgba(255,255,255,.22); }
    .btn-ghost-dark:hover { border-color: #E2C27A; color: #E2C27A; }

    /* Danger: quiet until hovered, then a short shake + fill */
    .btn-danger { background: transparent; color: #B4483A; padding: .5rem .75rem; font-size: .8rem; }
    .btn-danger:hover { background: #B4483A; color: #fff; animation: nudge .35s var(--ease-out); }
    @keyframes nudge { 0%,100% { transform: translateX(0) } 25% { transform: translateX(-2px) } 75% { transform: translateX(2px) } }

    /* Quiet text action: underline draws from the left */
    .link { position: relative; display: inline-flex; align-items: center; gap: .35rem; font-weight: 600; color: #101B33; }
    .link::after { content: ""; position: absolute; left: 0; right: 0; bottom: -2px; height: 1.5px; background: #B8892B; transform: scaleX(0); transform-origin: right; transition: transform .35s var(--ease-out); }
    .link:hover::after { transform: scaleX(1); transform-origin: left; }
    .link .back-icon { transition: transform .3s var(--ease-spring); }
    .link:hover .back-icon { transform: translateX(-4px); }

    /* Icon button: springy pop + icon tilt */
    .icon-btn { display: inline-flex; align-items: center; justify-content: center; height: 2.5rem; width: 2.5rem; border-radius: 999px; transition: transform .25s var(--ease-spring), background-color .2s, color .2s; }
    .icon-btn:hover { transform: scale(1.08); }
    .icon-btn:hover svg { animation: tilt .5s var(--ease-out); }
    .icon-btn:active { transform: scale(.92); }
    @keyframes tilt { 30% { transform: rotate(-12deg) } 60% { transform: rotate(8deg) } 100% { transform: rotate(0) } }

    /* Send: arrow flies out the top-right and comes back */
    .send-btn:hover .send-arrow { animation: fly .55s var(--ease-out); }
    @keyframes fly { 0% { transform: translate(0,0) } 45% { transform: translate(14px,-14px); opacity: 0 } 46% { transform: translate(-14px,14px); opacity: 0 } 100% { transform: translate(0,0); opacity: 1 } }

    /* Prompt chips: lift with a brass dot sliding in */
    .chip { display: inline-flex; align-items: center; gap: .5rem; border-radius: 999px; border: 1px solid #E2E5EC; background: #fff; padding: .55rem .9rem; font-size: .8rem; color: #3A4560; transition: transform .25s var(--ease-out), border-color .2s, box-shadow .25s; }
    .chip::before { content: ""; width: 6px; height: 6px; border-radius: 99px; background: #B8892B; transform: scale(0); margin-right: -.5rem; transition: transform .3s var(--ease-spring), margin .3s var(--ease-out); }
    .chip:hover { transform: translateY(-2px); border-color: #B8892B; box-shadow: 0 8px 18px -12px rgba(16,27,51,.45); }
    .chip:hover::before { transform: scale(1); margin-right: 0; }
    .chip:active { transform: translateY(0) scale(.97); }

    /* Sidebar nav: brass bar grows, label slides */
    .nav-link { position: relative; display: flex; align-items: center; gap: .75rem; border-radius: .7rem; padding: .7rem .85rem; font-size: .9rem; color: #A9B2C7; transition: color .2s, background-color .2s; }
    .nav-link::before { content: ""; position: absolute; left: -.85rem; top: 25%; bottom: 25%; width: 3px; border-radius: 0 3px 3px 0; background: #E2C27A; transform: scaleY(0); transition: transform .35s var(--ease-spring); }
    .nav-link .nav-label { transition: transform .3s var(--ease-out); }
    .nav-link:hover { color: #fff; background: rgba(255,255,255,.04); }
    .nav-link:hover .nav-label { transform: translateX(3px); }
    .nav-link:hover::before { transform: scaleY(.6); }
    .nav-link[aria-current="page"] { color: #fff; background: rgba(226,194,122,.1); }
    .nav-link[aria-current="page"]::before { transform: scaleY(1); }
    .nav-link[aria-current="page"] svg { color: #E2C27A; }
    .nav-pill::before { display: none; }
    .nav-pill[aria-current="page"] { color: #101B33; background: #E2C27A; }

    /* Upload pill: paperclip swings */
    .attach:hover .clip { animation: swing .6s var(--ease-out); transform-origin: top center; }
    @keyframes swing { 25% { transform: rotate(14deg) } 55% { transform: rotate(-9deg) } 80% { transform: rotate(4deg) } 100% { transform: rotate(0) } }

    /* ---------- Fields ---------- */
    .field { margin-top: .4rem; width: 100%; border-radius: .7rem; border: 1px solid #DCE0E8; background: #fff; padding: .75rem .9rem; font-size: .9rem; color: #101B33; transition: border-color .2s, box-shadow .2s; }
    .field::placeholder { color: #9AA1B2; }
    .field:hover { border-color: #C3C9D6; }
    .field:focus { outline: none; border-color: #101B33; box-shadow: 0 0 0 4px rgba(184,137,43,.18); }
    .label { display: block; font-size: .8rem; font-weight: 600; color: #3A4560; }
    .field-dark { background: rgba(255,255,255,.04); border-color: rgba(255,255,255,.14); color: #fff; }
    .field-dark:hover { border-color: rgba(255,255,255,.28); }
    .field-dark:focus { border-color: #E2C27A; box-shadow: 0 0 0 4px rgba(226,194,122,.16); }

    /* Ledger row: dotted leader between label and amount, like a buku kas */
    .leader { flex: 1; min-width: 1.5rem; border-bottom: 1.5px dotted #C9CED9; transform: translateY(-.3em); }

    /* Receipt edge */
    .receipt-edge { height: 12px; background: radial-gradient(circle at 8px 0, transparent 7px, #fff 7.5px) repeat-x; background-size: 16px 12px; }

    /* Progress fill animates once on load */
    .meter { height: 6px; border-radius: 99px; background: #E9ECF2; overflow: hidden; }
    .meter > span { display: block; height: 100%; border-radius: inherit; transform-origin: left; animation: grow 1.1s var(--ease-out) both .2s; }
    @keyframes grow { from { transform: scaleX(0) } }

    /* Single orchestrated page entrance */
    [data-enter] > * { animation: rise .7s var(--ease-out) both; }
    [data-enter] > *:nth-child(2) { animation-delay: .07s }
    [data-enter] > *:nth-child(3) { animation-delay: .14s }
    [data-enter] > *:nth-child(4) { animation-delay: .21s }
    [data-enter] > *:nth-child(n+5) { animation-delay: .28s }
    @keyframes rise { from { opacity: 0; transform: translateY(10px) } }

    .flash { animation: drop .5s var(--ease-spring) both; }
    @keyframes drop { from { opacity: 0; transform: translateY(-8px) scale(.98) } }

    .spinner { width: 1rem; height: 1rem; border-radius: 99px; border: 2px solid currentColor; border-right-color: transparent; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg) } }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation-duration: .01ms !important; animation-iteration-count: 1 !important; transition-duration: .01ms !important; }
    }
</style>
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
