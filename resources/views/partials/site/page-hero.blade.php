{{--
    Inner-page hero in the home page style: full-bleed photo, dark gradient, oversized lowercase headline.
    Expects: $image, $imageWidth, $imageHeight, $imageAlt, $eyebrow, $titleSmall, $titleLarge, $lead, $breadcrumb
    Optional: $imagePosition (object-position utility)
--}}
<section id="top" class="relative isolate overflow-hidden bg-black text-tertiary">
    <img
        src="{{ asset($image) }}"
        alt="{{ $imageAlt }}"
        width="{{ $imageWidth }}"
        height="{{ $imageHeight }}"
        fetchpriority="high"
        decoding="async"
        class="absolute inset-0 -z-20 size-full object-cover {{ $imagePosition ?? 'object-center' }}"
    >
    <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-black/90 via-black/55 to-black/25 md:bg-gradient-to-r md:from-black/85 md:via-black/55 md:to-black/10"></div>

    <div class="mx-auto flex min-h-[420px] max-w-[1200px] items-end px-5 pb-12 pt-24 md:min-h-[460px] md:items-center md:px-10 md:py-16">
        <div class="max-w-2xl">
            <nav aria-label="Breadcrumb" class="text-sm text-tertiary/60">
                <ol class="flex items-center gap-2">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-tertiary">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-tertiary">{{ $breadcrumb }}</li>
                </ol>
            </nav>

            <h1 class="mt-6 font-hero font-normal lowercase text-tertiary">
                <span class="block text-[clamp(2rem,3.6vw,3.25rem)] leading-none tracking-[-0.05em]">{{ $titleSmall }}</span>
                <span class="block text-[clamp(3rem,7vw,6rem)] leading-[0.95] tracking-[-0.045em] text-[#eefaff]">{{ $titleLarge }}</span>
            </h1>

            <p class="mt-6 max-w-xl text-lg leading-snug text-tertiary md:text-xl">{{ $lead }}</p>

            <p class="mt-8 text-sm uppercase tracking-[5px] text-tertiary/70">{{ $eyebrow }}</p>
        </div>
    </div>
</section>
