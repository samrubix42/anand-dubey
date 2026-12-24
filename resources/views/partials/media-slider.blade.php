{{--
    Auto-sliding press strip. Pauses on hover/focus; static and scrollable when reduced motion is on.
    Expects: $media (Profile::media()), $label (e.g. "09 · Media").
--}}
<section id="media" class="scroll-mt-20 overflow-hidden bg-mist py-24 md:py-32 lg:py-[150px]">
    <div class="mx-auto flex max-w-[1200px] flex-col gap-8 px-5 md:flex-row md:items-end md:justify-between md:px-10">
        <div>
            <p class="eyebrow">{{ $label }}</p>
            <h2 class="heading-lg mt-8">In the press</h2>
        </div>
        <p class="max-w-xs text-sm text-stone">Cover stories, interviews and features. Hover to pause.</p>
    </div>

    <div class="group relative mt-16 motion-reduce:overflow-x-auto md:mt-20">
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 z-10 w-12 bg-gradient-to-r from-mist to-transparent md:w-24"></div>
        <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 z-10 w-12 bg-gradient-to-l from-mist to-transparent md:w-24"></div>

        <ul class="flex w-max animate-marquee gap-5 pr-5 group-hover:[animation-play-state:paused] group-focus-within:[animation-play-state:paused] motion-reduce:animate-none">
            @foreach ([...$media, ...$media] as $index => $item)
                <li wire:key="media-slide-{{ $index }}" @if ($index >= count($media)) aria-hidden="true" @endif>
                    <a
                        href="{{ $item['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        @if ($index >= count($media)) tabindex="-1" @endif
                        class="flex h-full w-[300px] gap-5 rounded-md border bg-surface p-6 transition-colors hover:!border-secondary/30 md:w-[380px]"
                    >
                        @if ($item['image'])
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['imageAlt'] }}" width="{{ $item['imageWidth'] }}" height="{{ $item['imageHeight'] }}" loading="lazy" class="h-28 w-20 shrink-0 rounded-md object-cover">
                        @endif
                        <span class="flex min-w-0 flex-col">
                            <span class="label-sm text-primary">{{ $item['type'] }}</span>
                            <span class="mt-3 line-clamp-3 text-lg leading-snug text-secondary">{{ $item['title'] }}</span>
                            <span class="mt-auto pt-3 text-sm text-stone">{{ $item['outlet'] }} · {{ $item['date'] }}</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</section>
