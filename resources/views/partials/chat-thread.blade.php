{{-- Expects $messages sorted oldest first. --}}
@foreach($messages as $m)
    <article class="space-y-2">
        <div class="flex justify-end">
            <div class="max-w-[88%] md:max-w-[75%] rounded-2xl rounded-br-md px-4 py-3 text-[15px] leading-relaxed {{ $m->status === 'failed' ? 'bg-brick-soft text-brick' : 'bg-ink text-white' }}">
                @if($m->image_path)<img class="mb-2 max-h-60 rounded-xl object-contain" src="{{ route('chat.image', $m) }}" alt="Foto struk yang dikirim">@endif
                @if($m->message)<p class="whitespace-pre-wrap break-words">{{ $m->message }}</p>@endif
            </div>
        </div>
        @if($m->response)
            <div class="flex items-start gap-3">
                <span class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brass/15 text-brass-dark">@include('partials.icon', ['n' => 'spark', 'class' => 'h-4 w-4'])</span>
                <div class="max-w-[88%] md:max-w-[75%] rounded-2xl rounded-tl-md border border-paper-line bg-paper-2 px-4 py-3 text-[15px] leading-relaxed text-ink/90"><p class="whitespace-pre-wrap break-words">{{ $m->response }}</p></div>
            </div>
        @endif
        <p class="text-right text-[11px] text-fog-2">
            {{ $m->created_at?->translatedFormat('d M Y, H:i') }}
            @if($m->status === 'failed')<span class="ml-1 font-medium text-brick">Tidak terproses</span>@elseif($m->status === 'clarification')<span class="ml-1 font-medium text-brass-dark">Butuh detail tambahan</span>@endif
        </p>
    </article>
@endforeach
