{{-- AI message composer. $id must be unique on the page. --}}
<form class="rounded-2xl border border-paper-line bg-paper-2 p-2 shadow-[0_18px_40px_-28px_rgba(16,27,51,.45)] transition focus-within:border-ink/40 focus-within:shadow-[0_0_0_4px_rgba(184,137,43,.15)]" method="POST" action="{{ route('chat.store') }}" enctype="multipart/form-data" data-composer>
    @csrf
    <label class="sr-only" for="{{ $id }}-message">Pesan untuk asisten</label>
    <textarea id="{{ $id }}-message" class="block max-h-60 min-h-[3.5rem] w-full resize-none border-0 bg-transparent px-3 py-3 text-[15px] text-ink placeholder:text-fog-2 focus:outline-none focus:ring-0" name="message" rows="2" placeholder="{{ $placeholder ?? 'Contoh: bayar listrik 200rb kemarin' }}"></textarea>
    <div class="flex items-center justify-between gap-3 px-1 pb-1">
        <label class="attach inline-flex cursor-pointer items-center gap-2 rounded-full px-3 py-2 text-xs font-medium text-fog transition hover:bg-paper hover:text-ink focus-within:outline focus-within:outline-2 focus-within:outline-brass">
            <span class="clip inline-flex">@include('partials.icon', ['n' => 'clip', 'class' => 'h-4 w-4'])</span>
            <span data-file-name>Lampirkan foto struk</span>
            <input class="sr-only" type="file" name="image" accept="image/jpeg,image/png,image/webp">
        </label>
        <button class="send-btn btn btn-primary h-11 w-11 rounded-full p-0" type="submit" aria-label="Kirim pesan">
            <span class="send-arrow inline-flex">@include('partials.icon', ['n' => 'send', 'class' => 'h-5 w-5', 'stroke' => 2.2])</span>
        </button>
    </div>
</form>
@once
@push('scripts')
<script>
document.querySelectorAll('[data-composer]').forEach(function (form) {
    const input = form.querySelector('textarea');
    const file = form.querySelector('input[type=file]');
    const name = form.querySelector('[data-file-name]');
    input.addEventListener('input', function () { this.style.height = 'auto'; this.style.height = this.scrollHeight + 'px'; });
    input.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); } });
    file.addEventListener('change', function () { name.textContent = this.files[0]?.name || 'Lampirkan foto struk'; });
    form.addEventListener('submit', function () { const b = form.querySelector('button[type=submit]'); b.disabled = true; b.innerHTML = '<span class="spinner"></span>'; });
});
document.querySelectorAll('[data-prompt]').forEach(function (chip) {
    chip.addEventListener('click', function () { const input = document.querySelector('[data-composer] textarea'); input.value = chip.dataset.prompt; input.focus(); input.dispatchEvent(new Event('input')); });
});
</script>
@endpush
@endonce
