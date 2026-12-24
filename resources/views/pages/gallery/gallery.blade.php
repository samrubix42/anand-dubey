<div
    class="home-rs overflow-x-clip"
    x-data="{
        lightbox: null,
        index: 0,
        items() { return [...this.$root.querySelectorAll('[data-photo]')].map((el) => JSON.parse(el.dataset.photo)) },
        open(i) { this.index = i; this.lightbox = this.items()[i] },
        step(direction) {
            const items = this.items();
            this.index = (this.index + direction + items.length) % items.length;
            this.lightbox = items[this.index];
        },
        toGrid() { document.getElementById('photos').scrollIntoView({ behavior: 'smooth' }) },
    }"
    @keydown.escape.window="lightbox = null"
    @keydown.arrow-right.window="lightbox && step(1)"
    @keydown.arrow-left.window="lightbox && step(-1)"
>
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero ───────────── --}}
        @include('partials.site.page-hero', [
            'image' => 'images/pages/gallery-hero.webp',
            'imageWidth' => 1920,
            'imageHeight' => 1280,
            'imageAlt' => 'Anand Dubey lighting the ceremonial lamp at an IIM Sambalpur event',
            'imagePosition' => 'object-[30%_center]',
            'breadcrumb' => 'Gallery',
            'titleSmall' => 'moments from',
            'titleLarge' => 'the field',
            'lead' => 'Events, classrooms and factory floors.',
            'eyebrow' => 'Gallery',
        ])

        {{-- ───────────── Photos ───────────── --}}
        <section id="photos" aria-labelledby="photos-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 md:px-10 md:py-32">
                <div class="text-center">
                    <h2 id="photos-title" class="rs-title">Photo Gallery</h2>

                    <div role="group" aria-label="Filter photos" class="mt-10 flex flex-wrap justify-center gap-2">
                        @foreach ($albums as $key => $name)
                            <button
                                wire:key="album-{{ $key }}"
                                type="button"
                                wire:click="setAlbum('{{ $key }}')"
                                aria-pressed="{{ $album === $key ? 'true' : 'false' }}"
                                @class([
                                    'h-11 border px-6 text-sm uppercase transition-colors',
                                    'border-black bg-black text-tertiary' => $album === $key,
                                    'border-[#e2e2e2] text-black hover:border-black' => $album !== $key,
                                ])
                            >{{ $name }}</button>
                        @endforeach
                    </div>
                </div>

                <ul class="mt-14 grid gap-4 transition-opacity sm:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-50">
                    @foreach ($this->photos as $photo)
                        <li wire:key="photo-{{ $photo['src'] }}">
                            <figure class="group relative overflow-hidden bg-[#efefef]">
                                <button
                                    type="button"
                                    data-photo="{{ json_encode(['src' => asset($photo['src']), 'alt' => $photo['alt'], 'caption' => $photo['caption']]) }}"
                                    @click="open({{ $loop->index }})"
                                    class="block w-full cursor-zoom-in"
                                    aria-label="Open photo: {{ $photo['caption'] }}"
                                >
                                    <img
                                        src="{{ asset($photo['src']) }}"
                                        alt="{{ $photo['alt'] }}"
                                        loading="{{ $loop->index < 6 ? 'eager' : 'lazy' }}"
                                        decoding="async"
                                        class="aspect-[4/3] w-full object-cover object-[center_25%] transition-transform duration-700 group-hover:scale-[1.03]"
                                    >
                                </button>
                                <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent px-4 pb-4 pt-12 text-sm text-tertiary">{{ $photo['caption'] }}</figcaption>
                            </figure>
                        </li>
                    @endforeach
                </ul>

                {{-- ───────────── Pagination ───────────── --}}
                @if ($this->photos->hasPages())
                    <nav aria-label="Gallery pages" class="mt-14 flex flex-wrap items-center justify-center gap-2">
                        <button
                            type="button"
                            wire:click="previousPage"
                            @click="toGrid()"
                            @disabled($this->photos->onFirstPage())
                            class="h-11 border border-[#e2e2e2] px-5 text-sm uppercase text-black transition-colors hover:border-black disabled:pointer-events-none disabled:opacity-30"
                        ><span aria-hidden="true">←</span> Prev</button>

                        @foreach (range(1, $this->photos->lastPage()) as $number)
                            <button
                                wire:key="page-{{ $number }}"
                                type="button"
                                wire:click="gotoPage({{ $number }})"
                                @click="toGrid()"
                                @if ($number === $this->photos->currentPage()) aria-current="page" @endif
                                aria-label="Page {{ $number }}"
                                @class([
                                    'size-11 border text-sm transition-colors',
                                    'border-black bg-black text-tertiary' => $number === $this->photos->currentPage(),
                                    'border-[#e2e2e2] text-black hover:border-black' => $number !== $this->photos->currentPage(),
                                ])
                            >{{ $number }}</button>
                        @endforeach

                        <button
                            type="button"
                            wire:click="nextPage"
                            @click="toGrid()"
                            @disabled(! $this->photos->hasMorePages())
                            class="h-11 border border-[#e2e2e2] px-5 text-sm uppercase text-black transition-colors hover:border-black disabled:pointer-events-none disabled:opacity-30"
                        >Next <span aria-hidden="true">→</span></button>
                    </nav>

                    <p class="mt-5 text-center text-sm text-[#9c9c9c]">Showing {{ $this->photos->firstItem() }}–{{ $this->photos->lastItem() }} of {{ $this->photos->total() }} photos</p>
                @endif
            </div>
        </section>

        {{-- ───────────── Contact ───────────── --}}
        <section id="contact" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">Planning an Event?</h2>
                <a href="{{ route('contact') }}" class="rs-btn mt-10">Invite me to speak <span aria-hidden="true">➜</span></a>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')

    {{-- ───────────── Lightbox ───────────── --}}
    <div
        x-show="lightbox"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-[70] flex items-center justify-center bg-black/90 p-4 md:p-10"
        role="dialog"
        aria-modal="true"
        aria-label="Photo viewer"
        @click.self="lightbox = null"
    >
        <template x-if="lightbox">
            <figure x-trap.noscroll="lightbox" class="flex max-h-full w-full max-w-5xl flex-col items-center">
                <img :src="lightbox.src" :alt="lightbox.alt" class="max-h-[75svh] w-auto object-contain shadow-2xl">
                <figcaption class="mt-4 text-center text-lg uppercase text-tertiary" x-text="lightbox.caption"></figcaption>
                <div class="mt-5 flex gap-3">
                    <button type="button" @click="step(-1)" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30" aria-label="Previous photo">← Prev</button>
                    <button type="button" @click="lightbox = null" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30">Close</button>
                    <button type="button" @click="step(1)" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30" aria-label="Next photo">Next →</button>
                </div>
            </figure>
        </template>
    </div>
</div>
