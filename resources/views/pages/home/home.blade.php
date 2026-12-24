<div class="home-rs overflow-x-clip">
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero: full-bleed photo with oversized headline (ankurwarikoo.com style) ───────────── --}}
        <section id="top" class="relative isolate overflow-hidden bg-black text-tertiary" x-data="{ ready: false }" x-init="setTimeout(() => ready = true, 60)">
            {{-- Painted immediately (no fade) so it stays a fast LCP; the 1024px file serves phones. Anchored to the top so his head keeps clear space under the header and the bottom-right watermark crops out. --}}
            <img
                src="{{ asset('images/home-hero-1920.webp') }}"
                srcset="{{ asset('images/home-hero-1024.webp') }} 1024w, {{ asset('images/home-hero-1920.webp') }} 1920w"
                sizes="100vw"
                alt="Anand Dubey, arms crossed, inside an industrial laundry"
                width="1920"
                height="1080"
                fetchpriority="high"
                decoding="async"
                class="absolute inset-0 -z-20 size-full object-cover object-[68%_top]"
            >
            <div aria-hidden="true" class="absolute inset-0 -z-10 bg-gradient-to-t from-black/85 via-black/40 to-black/10 md:bg-gradient-to-r md:from-black/70 md:via-black/25 md:to-transparent"></div>

            <div class="mx-auto flex min-h-[460px] max-w-[1200px] items-end px-5 pb-12 pt-32 md:min-h-[500px] md:items-center md:px-10 md:py-16 lg:min-h-[560px]">
                <div class="max-w-xl transition duration-1000 ease-out" :class="ready ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'">
                    <h1 class="font-hero font-normal lowercase text-tertiary">
                        <span class="block text-[clamp(2.25rem,4vw,3.5rem)] leading-none tracking-[-0.05em]">laundry is</span>
                        <span class="block text-[clamp(4rem,8.5vw,6.875rem)] leading-[0.95] tracking-[-0.045em] text-[#eefaff]">an industry</span>
                    </h1>

                    <p class="mt-6 max-w-[26rem] text-lg leading-snug text-tertiary md:text-xl">For 20+ years I’ve helped India turn everyday laundry into an organised, sustainable business.</p>

                    <p class="mt-8 text-sm uppercase tracking-[5px] text-tertiary/70"> Anand Dubey</p>
                </div>
            </div>
        </section>

        {{-- ───────────── As featured on ───────────── --}}
        <section aria-label="As featured on" class="bg-[#efefef]">
            <div class="mx-auto max-w-[1200px] px-5 py-14 text-center md:px-10 md:py-16">
                <p class="text-sm font-normal uppercase tracking-[0.14em] text-[#666]">As featured on</p>
                <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                    @foreach ($press as $item)
                        <li wire:key="press-{{ $loop->index }}">
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="font-serif-press text-xl text-[#8a8a8a] transition-colors hover:text-black md:text-[22px]">{{ $item['outlet'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── About: photo left, text right ───────────── --}}
        <section id="about" class="grid bg-surface lg:grid-cols-2">
            <div class="relative min-h-[420px] bg-black lg:min-h-[640px]">
                <img
                    src="{{ asset('images/gallery/portrait-studio.webp') }}"
                    alt="Anand Dubey"
                    width="1005"
                    height="1421"
                    loading="lazy"
                    class="absolute inset-0 size-full object-cover object-top grayscale"
                >
            </div>

            <div class="flex items-center px-5 py-20 md:px-16 lg:py-24">
                <div class="max-w-lg">
                    <h2 class="rs-title">Anand Dubey</h2>
                    <p class="rs-sub mt-4">Laundry Expert · Speaker · Industry Builder</p>

                    <div class="mt-8 space-y-5 text-lg leading-relaxed text-black">
                        <p>For over 20 years, Anand has helped turn laundry in India from roadside ironing into an organised industry  from early self-service laundromats to 5,000+ retail stores.</p>
                        <p>Today he helps hotels, hospitals and entrepreneurs build laundry that is efficient and sustainable.</p>
                    </div>

                    <a href="{{ route('about') }}" class="rs-btn mt-10">More about Anand <span aria-hidden="true">➜</span></a>

                </div>
            </div>
        </section>

        {{-- ───────────── Expertise ───────────── --}}
        <section id="expertise" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">What I Do</h2>
                <p class="rs-sub mt-4">Commercial, retail and industrial laundry</p>

                <div class="mt-16 grid gap-12 md:mt-20 md:grid-cols-3 md:gap-10">
                    @foreach ($expertise as $item)
                        <article wire:key="expertise-{{ $loop->index }}">
                            <h3 class="text-xl font-normal uppercase text-black">{{ $item['title'] }}</h3>
                            <p class="mx-auto mt-4 max-w-xs leading-relaxed text-black/70">{{ $item['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Quote ───────────── --}}
        <section class="relative isolate overflow-hidden bg-secondary text-tertiary">
            <img
                src="{{ asset('images/jensen-industrial.webp') }}"
                alt=""
                width="1248"
                height="832"
                loading="lazy"
                class="absolute inset-0 -z-10 size-full object-cover opacity-30"
            >
            <figure class="mx-auto max-w-[1000px] px-5 py-28 text-center md:px-10 md:py-40">
                <blockquote class="text-[28px] font-light leading-[1.3] md:text-[40px]">“{{ $quote }}”</blockquote>
                <figcaption class="mt-8 text-sm uppercase tracking-[5px] text-tertiary/60">Anand Dubey</figcaption>
            </figure>
        </section>

        {{-- ───────────── Press: robinsharma.com "podcast" pattern  beige band, text + square button left, cover right ───────────── --}}
        <section id="press" class="bg-sand">
            <div class="mx-auto grid max-w-[1200px] items-center gap-14 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-2 lg:gap-20">
                <div>
                    <h2 class="rs-title">In The Press</h2>
                    <p class="rs-sub mt-4">{{ $coverStory['outlet'] }} · Cover Story</p>
                    <p class="mt-8 max-w-md text-lg leading-relaxed text-black">“{{ $coverStory['title'] }}”  the story of how Anand helped build India’s organised laundry industry.</p>
                    <a href="{{ $coverStory['url'] }}" target="_blank" rel="noopener noreferrer" class="rs-btn mt-10">Read the cover story <span aria-hidden="true">➜</span></a>
                </div>

                <a href="{{ $coverStory['url'] }}" target="_blank" rel="noopener noreferrer" class="group mx-auto block w-full max-w-[360px] lg:mr-0">
                    <img
                        src="{{ asset($coverStory['image']) }}"
                        alt="{{ $coverStory['imageAlt'] }}"
                        width="{{ $coverStory['imageWidth'] }}"
                        height="{{ $coverStory['imageHeight'] }}"
                        loading="lazy"
                        class="w-full rounded-lg transition-transform duration-500 group-hover:-translate-y-1"
                    >
                </a>
            </div>
        </section>

        {{-- ───────────── More press: centred title + simple cards ───────────── --}}
        <section aria-labelledby="more-press-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 id="more-press-title" class="rs-title">Featured Stories</h2>
                <p class="rs-sub mt-4">Interviews and profiles</p>

                {{-- Auto-sliding carousel: advances every 4s, pauses on hover/focus/touch, respects reduced motion. --}}
                <div
                    x-data="{
                        index: 0,
                        count: {{ count($articles) }},
                        paused: false,
                        perView() { return Math.max(1, Math.round(this.$refs.track.clientWidth / this.step())) },
                        step() {
                            const first = this.$refs.track.querySelector('[data-slide]');
                            return first ? first.offsetWidth + 24 : 1;
                        },
                        maxIndex() { return Math.max(0, this.count - this.perView()) },
                        go(i) {
                            const max = this.maxIndex();
                            this.index = i > max ? 0 : (i < 0 ? max : i);
                            this.$refs.track.scrollTo({ left: this.index * this.step(), behavior: 'smooth' });
                        },
                        sync() { this.index = Math.min(Math.round(this.$refs.track.scrollLeft / this.step()), this.maxIndex()) },
                        start() {
                            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                            setInterval(() => { if (! this.paused) this.go(this.index + 1) }, 4000);
                        },
                    }"
                    x-init="start()"
                    @mouseenter="paused = true"
                    @mouseleave="paused = false"
                    @focusin="paused = true"
                    @focusout="paused = false"
                    @touchstart.passive="paused = true"
                    class="mt-16"
                    aria-roledescription="carousel"
                    aria-label="Featured stories"
                >
                    <ul
                        x-ref="track"
                        @scroll.debounce.100ms="sync()"
                        class="flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-2 text-left [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
                    >
                        @foreach ($articles as $article)
                            <li wire:key="article-{{ $loop->index }}" data-slide aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" class="shrink-0 basis-[85%] snap-start sm:basis-[calc(50%-12px)] lg:basis-[calc(33.333%-16px)]">
                                @include('partials.press-card', ['item' => $article])
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-8 flex items-center justify-between gap-6">
                        <div class="flex gap-2" aria-label="Choose a story">
                            <template x-for="i in maxIndex() + 1" :key="i">
                                <button
                                    type="button"
                                    @click="go(i - 1)"
                                    :aria-label="'Go to story ' + i"
                                    :aria-current="index === i - 1"
                                    :class="index === i - 1 ? 'w-8 bg-black' : 'w-3 bg-black/20 hover:bg-black/40'"
                                    class="h-[3px] transition-all duration-300"
                                ></button>
                            </template>
                        </div>

                        <div class="flex shrink-0 gap-2">
                            <button type="button" @click="go(index - 1)" class="flex size-11 items-center justify-center border border-[#e2e2e2] text-black transition-colors hover:border-black hover:bg-black hover:text-tertiary" aria-label="Previous story">
                                <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M10 3 5 8l5 5" /></svg>
                            </button>
                            <button type="button" @click="go(index + 1)" class="flex size-11 items-center justify-center border border-[#e2e2e2] text-black transition-colors hover:border-black hover:bg-black hover:text-tertiary" aria-label="Next story">
                                <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="m6 3 5 5-5 5" /></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <a href="{{ route('press') }}" class="rs-btn mt-14">All press coverage <span aria-hidden="true">➜</span></a>
            </div>
        </section>

        {{-- ───────────── Gallery ───────────── --}}
        @include('partials.gallery', ['label' => 'Gallery', 'moreUrl' => route('gallery')])

        {{-- ───────────── Contact ───────────── --}}
        <section id="contact" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">Let’s Talk Laundry</h2>
                <p class="rs-sub mt-4">Planning a laundry business or upgrade? Start here.</p>
                <button type="button" @click="$dispatch('open-contact')" class="rs-btn mt-10">Get in touch <span aria-hidden="true">➜</span></button>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')

    @include('partials.site.contact-modal')
</div>
