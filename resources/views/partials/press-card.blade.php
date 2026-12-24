{{--
    Press story card: featured image, outlet, date, headline and a "Read" link.
    Expects: $item (one Profile::media() entry). Optional: $aspect (image aspect-ratio utility).
--}}
<a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="group flex h-full flex-col border border-[#e2e2e2] bg-surface transition-colors hover:border-black">
    <span class="block {{ $aspect ?? 'aspect-[4/3]' }} overflow-hidden bg-[#efefef]">
        <img
            src="{{ asset($item['image']) }}"
            alt="{{ $item['imageAlt'] }}"
            width="{{ $item['imageWidth'] }}"
            height="{{ $item['imageHeight'] }}"
            loading="lazy"
            decoding="async"
            class="size-full object-cover object-top transition-transform duration-500 group-hover:scale-[1.03]"
        >
    </span>
    <span class="flex flex-1 flex-col p-7">
        <span class="text-lg font-normal uppercase text-black">{{ $item['outlet'] }}</span>
        <span class="mt-1 text-sm text-[#9c9c9c]">{{ $item['type'] }} · {{ $item['date'] }}</span>
        <span class="mt-5 leading-relaxed text-black/75">{{ $item['title'] }}</span>
        <span class="mt-auto inline-flex items-center gap-2 pt-8 text-[15px] uppercase text-black transition-colors group-hover:text-primary">Read <span aria-hidden="true">➜</span></span>
    </span>
</a>
