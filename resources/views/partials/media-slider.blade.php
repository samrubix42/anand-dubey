{{--
    Auto-sliding press strip. Pauses on hover/focus; static and scrollable when reduced motion is on.
    Expects: $media (Profile::media()), $label (e.g. "09 · Media").
--}}
<section id="media" class="scroll-mt-20 overflow-hidden border-y border-border bg-surface py-20 md:py-28">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-4 px-5 md:flex-row md:items-end md:justify-between md:px-8">
        <div>
            <p class="label-sm text-primary">{{ $label }}</p>
            <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">In the press</h2>
        </div>
        <p class="max-w-xs text-sm text-secondary/60">Cover stories, interviews and features. Hover to pause.</p>
    </div>

    <div class="group relative mt-12 motion-reduce:overflow-x-auto">
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-surface to-transparent md:w-24"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-surface to-transparent md:w-24"></div>

        <ul class="flex w-max animate-marquee gap-5 pr-5 group-hover:[animation-play-state:paused] group-focus-within:[animation-play-state:paused] motion-reduce:animate-none">
            @foreach ([...$media, ...$media] as $index => $item)
                <li wire:key="media-slide-{{ $index }}" @if ($index >= count($media)) aria-hidden="true" @endif>
                    <a
                        href="{{ $item['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        @if ($index >= count($media)) tabindex="-1" @endif
                        class="flex h-full w-[300px] gap-4 rounded-xl border bg-neutral p-5 transition-colors hover:!border-secondary/30 md:w-[360px]"
                    >
                        @if ($item['image'])
                            <img src="{{ asset($item['image']) }}" alt="" loading="lazy" class="h-28 w-20 shrink-0 rounded-md object-cover">
                        @endif
                        <span class="flex min-w-0 flex-col">
                            <span class="label-sm text-primary">{{ $item['type'] }}</span>
                            <span class="mt-2 line-clamp-3 font-semibold leading-snug tracking-tight">{{ $item['title'] }}</span>
                            <span class="mt-auto pt-3 text-sm text-stone">{{ $item['outlet'] }} · {{ $item['date'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
