{{--
    Auto-playing photo carousel with album filter and lightbox.
    Expects: $gallery (Profile::gallery()), $albums (Profile::galleryAlbums()), $label (e.g. "08 · Gallery").
    Optional: $moreUrl (adds a "View full gallery" button).
--}}
<section
    id="gallery"
    class="scroll-mt-20 overflow-hidden py-24 md:py-32 lg:py-[150px]"
    aria-roledescription="carousel"
    aria-label="Photo gallery"
    x-data="{
        items: @js(array_map(fn ($photo) => [...$photo, 'src' => asset($photo['src'])], $gallery)),
        album: 'all',
        index: 0,
        paused: false,
        timer: null,
        lightbox: null,
        get visible() { return this.items.filter((item) => this.album === 'all' || item.album === this.album) },
        step() {
            const first = this.$refs.track.querySelector('[data-slide]');
            return first ? first.offsetWidth + 16 : 0;
        },
        go(i) {
            const count = this.visible.length;
            this.index = (i + count) % count;
            this.$refs.track.scrollTo({ left: this.index * this.step(), behavior: 'smooth' });
        },
        sync() {
            const step = this.step();
            if (step) this.index = Math.min(Math.round(this.$refs.track.scrollLeft / step), this.visible.length - 1);
        },
        setAlbum(key) {
            this.album = key;
            this.index = 0;
            this.$nextTick(() => this.$refs.track.scrollTo({ left: 0 }));
        },
        start() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            this.timer = setInterval(() => { if (! this.paused && this.lightbox === null) this.go(this.index + 1) }, 4000);
        },
        openAt(i) { this.lightbox = i },
        shift(delta) { this.lightbox = (this.lightbox + delta + this.visible.length) % this.visible.length },
    }"
    x-init="start()"
    @keydown.escape.window="lightbox = null"
>
    <div class="mx-auto max-w-[1200px] px-5 md:px-10">
        <div class="flex flex-col gap-8 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">{{ $label }}</p>
                <h2 class="heading-lg mt-8">Moments from the field.</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Albums">
                @foreach ($albums as $key => $name)
                    <button
                        type="button"
                        role="tab"
                        wire:key="album-{{ $key }}"
                        @click="setAlbum('{{ $key }}')"
                        :aria-selected="album === '{{ $key }}'"
                        :class="album === '{{ $key }}' ? '!border-secondary bg-secondary text-tertiary' : 'text-secondary/70 hover:!border-secondary/40'"
                        class="rounded-full border px-5 py-2 text-xs uppercase tracking-[0.14em] transition-colors"
                    >{{ $name }}</button>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Track --}}
    <div
        class="relative mx-auto mt-16 max-w-[1200px] px-5 md:mt-20 md:px-10"
        @mouseenter="paused = true"
        @mouseleave="paused = false"
        @focusin="paused = true"
        @focusout="paused = false"
        @touchstart.passive="paused = true"
    >
        <div
            x-ref="track"
            @scroll.debounce.100ms="sync()"
            class="flex snap-x snap-mandatory gap-4 overflow-x-auto scroll-smooth pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        >
            <template x-for="(item, i) in visible" :key="item.src">
                <figure data-slide class="group relative shrink-0 basis-[85%] snap-start overflow-hidden rounded-md bg-border sm:basis-[calc(50%-8px)] lg:basis-[calc(33.333%-11px)]">
                    <button type="button" class="block w-full cursor-zoom-in" @click="openAt(i)" :aria-label="'Open photo: ' + item.caption">
                        <img :src="item.src" :alt="item.alt" loading="lazy" class="aspect-[4/3] w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]">
                    </button>
                    <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-secondary/80 to-transparent px-4 pb-4 pt-12 text-sm text-tertiary" x-text="item.caption"></figcaption>
                </figure>
            </template>
        </div>

        {{-- Controls --}}
        <div class="mt-8 flex items-center justify-between gap-6">
            <div class="flex flex-wrap gap-1.5" aria-label="Slides">
                <template x-for="(item, i) in visible" :key="'dot-' + item.src">
                    <button
                        type="button"
                        @click="go(i)"
                        :aria-label="'Go to photo ' + (i + 1)"
                        :aria-current="index === i"
                        :class="index === i ? 'w-6 bg-primary' : 'w-1.5 bg-secondary/20 hover:bg-secondary/40'"
                        class="h-1.5 rounded-full transition-all duration-300"
                    ></button>
                </template>
            </div>

            <div class="flex shrink-0 gap-2">
                <button type="button" @click="go(index - 1)" class="flex size-11 items-center justify-center rounded-full border transition-colors hover:!border-secondary hover:bg-secondary hover:text-tertiary" aria-label="Previous photo">
                    <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M10 3 5 8l5 5" /></svg>
                </button>
                <button type="button" @click="go(index + 1)" class="flex size-11 items-center justify-center rounded-full border transition-colors hover:!border-secondary hover:bg-secondary hover:text-tertiary" aria-label="Next photo">
                    <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m6 3 5 5-5 5" /></svg>
                </button>
            </div>
        </div>

        @isset($moreUrl)
            <div class="mt-12 text-center">
                <a href="{{ $moreUrl }}" class="rs-btn">View full gallery <span aria-hidden="true">➜</span></a>
            </div>
        @endisset
    </div>

    {{-- Lightbox --}}
    <div
        x-show="lightbox !== null"
        x-cloak
        x-transition.opacity.duration.200ms
        x-trap.noscroll="lightbox !== null"
        @keydown.arrow-right.window="lightbox !== null && shift(1)"
        @keydown.arrow-left.window="lightbox !== null && shift(-1)"
        class="fixed inset-0 z-[70] flex items-center justify-center bg-secondary/95 p-4 md:p-10"
        role="dialog"
        aria-modal="true"
        aria-label="Photo viewer"
    >
        <button type="button" class="absolute inset-0 cursor-zoom-out" @click="lightbox = null" aria-label="Close photo viewer"></button>

        <template x-if="lightbox !== null">
            <figure class="relative flex max-h-full max-w-5xl flex-col items-center">
                <img :src="visible[lightbox].src" :alt="visible[lightbox].alt" class="max-h-[78svh] w-auto rounded-lg object-contain">
                <figcaption class="mt-4 text-center text-sm text-tertiary/80">
                    <span x-text="visible[lightbox].caption"></span>
                    <span class="ml-2 text-tertiary/40" x-text="(lightbox + 1) + ' / ' + visible.length"></span>
                </figcaption>
            </figure>
        </template>

        <button type="button" @click="shift(-1)" class="absolute left-3 top-1/2 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-tertiary/10 text-tertiary transition-colors hover:bg-tertiary/20 md:left-6" aria-label="Previous photo">
            <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M10 3 5 8l5 5" /></svg>
        </button>
        <button type="button" @click="shift(1)" class="absolute right-3 top-1/2 flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-tertiary/10 text-tertiary transition-colors hover:bg-tertiary/20 md:right-6" aria-label="Next photo">
            <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m6 3 5 5-5 5" /></svg>
        </button>
        <button type="button" @click="lightbox = null" class="absolute right-3 top-3 flex size-11 items-center justify-center rounded-full bg-tertiary/10 text-tertiary transition-colors hover:bg-tertiary/20 md:right-6 md:top-6" aria-label="Close">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
    </div>
</section>
