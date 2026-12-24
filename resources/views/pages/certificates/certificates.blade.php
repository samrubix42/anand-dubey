<div
    class="home-rs overflow-x-clip"
    x-data="{
        filter: 'all',
        lightbox: null,
        items: @js($lightboxItems),
        show(index) { this.lightbox = index },
        step(direction) { this.lightbox = (this.lightbox + direction + this.items.length) % this.items.length },
    }"
    @keydown.escape.window="lightbox = null"
    @keydown.arrow-right.window="lightbox !== null && step(1)"
    @keydown.arrow-left.window="lightbox !== null && step(-1)"
>
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero ───────────── --}}
        @include('partials.site.page-hero', [
            'image' => 'images/pages/certificates-hero.webp',
            'imageWidth' => 1920,
            'imageHeight' => 1280,
            'imageAlt' => 'Anand Dubey receiving a Distinguished Speaker recognition on stage at IIM Sambalpur',
            'imagePosition' => 'object-[35%_center]',
            'breadcrumb' => 'Certificates',
            'titleSmall' => 'certificates',
            'titleLarge' => '& awards',
            'lead' => 'Awards, speaker recognitions and certificates.',
            'eyebrow' => 'Anand Dubey',
        ])

        {{-- ───────────── Certificates ───────────── --}}
        <section aria-labelledby="list-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 md:px-10 md:py-32">
                <div class="text-center">
                    <h2 id="list-title" class="rs-title">All Recognitions</h2>

                    <div role="group" aria-label="Filter certificates" class="mt-10 flex flex-wrap justify-center gap-2">
                        @foreach ($categories as $value => $label)
                            <button
                                wire:key="filter-{{ $value }}"
                                type="button"
                                @click="filter = '{{ $value }}'"
                                :aria-pressed="filter === '{{ $value }}'"
                                :class="filter === '{{ $value }}' ? 'border-black bg-black text-tertiary' : 'border-[#e2e2e2] text-black hover:border-black'"
                                class="h-11 border px-6 text-sm uppercase transition-colors"
                            >{{ $label }}</button>
                        @endforeach
                    </div>
                </div>

                <ol class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($certificates as $certificate)
                        <li
                            wire:key="certificate-{{ $certificate['slug'] }}"
                            id="{{ $certificate['slug'] }}"
                            x-show="filter === 'all' || filter === '{{ $certificate['category'] }}'"
                            x-transition.opacity
                        >
                            <article class="group h-full border border-[#e2e2e2] transition-colors hover:border-black">
                                <button type="button" @click="show({{ $loop->index }})" class="block aspect-[4/3] w-full overflow-hidden bg-sand" aria-label="Enlarge: {{ $certificate['title'] }}">
                                    <img
                                        src="{{ asset('images/certificates/'.$certificate['slug'].'-800.webp') }}"
                                        srcset="{{ asset('images/certificates/'.$certificate['slug'].'-800.webp') }} 800w, {{ asset('images/certificates/'.$certificate['slug'].'-1600.webp') }} 1600w"
                                        sizes="(min-width: 1024px) 380px, (min-width: 640px) 50vw, 100vw"
                                        alt="{{ $certificate['alt'] }}"
                                        width="{{ $certificate['width'] }}"
                                        height="{{ $certificate['height'] }}"
                                        loading="{{ $loop->index < 3 ? 'eager' : 'lazy' }}"
                                        decoding="async"
                                        class="size-full object-contain p-5 transition-transform duration-500 group-hover:scale-[1.03]"
                                    >
                                </button>

                                <div class="p-6">
                                    <h3 class="text-base font-normal uppercase leading-snug text-black">{{ $certificate['title'] }}</h3>
                                    <p class="mt-2 text-sm text-[#9c9c9c]">{{ $certificate['issuer'] }} · <time datetime="{{ $certificate['date'] }}">{{ $certificate['dateLabel'] }}</time></p>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ───────────── Contact ───────────── --}}
        <section id="contact" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">Planning an Event?</h2>
                                <div class="mt-10 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('contact') }}" class="rs-btn">Invite me to speak <span aria-hidden="true">➜</span></a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')

    {{-- ───────────── Lightbox ───────────── --}}
    <div
        x-show="lightbox !== null"
        x-cloak
        x-transition.opacity
        class="fixed inset-0 z-[70] flex items-center justify-center bg-black/90 p-4 md:p-10"
        role="dialog"
        aria-modal="true"
        aria-label="Certificate viewer"
        @click.self="lightbox = null"
    >
        <template x-if="lightbox !== null">
            <figure x-trap.noscroll="lightbox !== null" class="flex max-h-full w-full max-w-4xl flex-col items-center">
                <img :src="items[lightbox].src" :alt="items[lightbox].alt" class="max-h-[75svh] w-auto object-contain shadow-2xl">
                <figcaption class="mt-4 text-center text-tertiary">
                    <span class="block text-lg uppercase" x-text="items[lightbox].title"></span>
                    <span class="mt-1 block text-sm text-tertiary/60" x-text="items[lightbox].meta"></span>
                </figcaption>
                <div class="mt-5 flex gap-3">
                    <button type="button" @click="step(-1)" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30" aria-label="Previous certificate">← Prev</button>
                    <button type="button" @click="lightbox = null" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30">Close</button>
                    <button type="button" @click="step(1)" class="rs-btn !h-10 !px-5 !text-sm border border-tertiary/30" aria-label="Next certificate">Next →</button>
                </div>
            </figure>
        </template>
    </div>
</div>
