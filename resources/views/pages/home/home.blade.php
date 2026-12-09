<div class="overflow-x-clip">
    @include('partials.site.header')

    <main>
        {{-- ───────────── Hero: copy left, transparent cutout portrait right ───────────── --}}
        <section id="top" class="border-b border-border" x-data="{ ready: false }" x-init="setTimeout(() => ready = true, 60)">
            <div class="mx-auto grid max-w-[1200px] items-end gap-8 px-5 pt-24 md:px-8 md:pt-28 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7 lg:self-center lg:pb-16">
                    <p class="label-sm inline-flex items-center gap-2 text-stone">
                        <span class="size-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                        Country Head · India &amp; South Asia · JENSEN Group
                    </p>

                    <h1 class="mt-5 font-display text-[clamp(2.75rem,5.6vw,5.25rem)] uppercase leading-[0.95] text-secondary">
                        Building India’s<br>laundry industry<span class="text-primary">.</span>
                    </h1>

                    <p class="mt-6 max-w-[34rem] text-body-lg text-secondary/70">
                        Two decades shaping commercial and industrial laundry across India from pioneering self-service laundromats and retail franchises to automated tunnel washers for hotels, hospitals, and Indian Railways.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <button type="button" @click="$dispatch('open-contact')" class="btn-primary">Get in touch <span aria-hidden="true">→</span></button>
                        <a href="#about" class="btn-outline">Read his story</a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <img
                        src="{{ asset('images/anand-dubey.webp') }}"
                        alt="Anand Dubey, Country Head for India and South Asia at JENSEN Group"
                        width="864"
                        height="1152"
                        fetchpriority="high"
                        class="mx-auto block h-auto max-h-[min(74svh,640px)] w-auto transition duration-700 ease-out lg:ml-auto lg:mr-0"
                        :class="ready ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-3'"
                    >
                </div>
            </div>
        </section>

        {{-- ───────────── Key numbers ───────────── --}}
        <section aria-label="Key numbers" class="border-b border-border bg-surface">
            <dl class="mx-auto grid max-w-[1200px] grid-cols-2 lg:grid-cols-4">
                @foreach ($stats as $index => $stat)
                    <div
                        wire:key="stat-{{ $index }}"
                        x-data="{
                            current: 0,
                            target: {{ $stat['value'] }},
                            animate() {
                                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { this.current = this.target; return; }
                                const start = performance.now();
                                const tick = (now) => {
                                    const p = Math.min((now - start) / 1400, 1);
                                    this.current = Math.round(this.target * (1 - Math.pow(1 - p, 3)));
                                    if (p < 1) requestAnimationFrame(tick);
                                };
                                requestAnimationFrame(tick);
                            }
                        }"
                        x-intersect.once="animate()"
                        @class([
                            'flex flex-col-reverse gap-2 border-border px-5 py-8 md:px-8 md:py-10',
                            'border-r' => $index % 2 === 0,
                            'lg:border-r' => $index < 3,
                            'border-t lg:border-t-0' => $index >= 2,
                        ])
                    >
                        <dt class="text-sm leading-snug text-stone">{{ $stat['label'] }}</dt>
                        <dd class="font-display text-5xl leading-none text-secondary md:text-[56px]">
                            <span x-text="current.toLocaleString('en-IN')">{{ number_format($stat['value']) }}</span><span class="text-primary">{{ $stat['suffix'] }}</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- ───────────── About ───────────── --}}
        @include('partials.about', ['label' => '01 · About'])

        {{-- ───────────── Story (CEO India Magazine cover story) ───────────── --}}
        @include('partials.story', ['label' => '02 · Story'])

        {{-- ───────────── Expertise ───────────── --}}
        <section class="border-y border-border bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
                <div class="max-w-2xl">
                    <p class="label-sm text-primary">03 · Expertise</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">What he brings</h2>
                    <p class="mt-4 text-secondary/60">Skills built at multinationals and sharpened over two decades in commercial laundry.</p>
                </div>

                <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($expertise as $index => $item)
                        <article wire:key="expertise-{{ $index }}" class="group rounded-xl border border-border p-6 transition-colors hover:border-secondary/30">
                            <span class="flex size-9 items-center justify-center rounded-full bg-primary/10 text-sm font-semibold text-primary">{{ $index + 1 }}</span>
                            <h3 class="mt-6 text-lg font-semibold tracking-tight">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-[15px] leading-relaxed text-secondary/60">{{ $item['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Career (Livewire) ───────────── --}}
        <section id="career" class="mx-auto max-w-[1200px] scroll-mt-20 px-5 py-20 md:px-8 md:py-28">
            <div class="mb-12 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="label-sm text-primary">04 · Career</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Three chapters</h2>
                </div>
                <p class="max-w-xs text-sm text-secondary/60">Tap a chapter to see the role, what it involved and what came of it.</p>
            </div>

            <livewire:career-timeline />
        </section>

        {{-- ───────────── Journey ───────────── --}}
        <section id="journey" class="scroll-mt-20 border-y border-border bg-surface">
            <div class="mx-auto grid max-w-[1200px] gap-12 px-5 py-20 md:px-8 md:py-28 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28">
                        <p class="label-sm text-primary">05 · Journey</p>
                        <h2 class="font-serif mt-4 text-[32px] leading-[1.2] md:text-headline-md">From one laundromat to a national industry.</h2>
                        <p class="mt-5 text-secondary/60">Key moments, year by year.</p>
                    </div>
                </div>

                <ol
                    class="relative lg:col-span-8"
                    x-data="{ progress: 0 }"
                    @scroll.window.throttle.50ms="
                        const r = $el.getBoundingClientRect();
                        progress = Math.min(Math.max((window.innerHeight * 0.6 - r.top) / r.height, 0), 1);
                    "
                >
                    <span aria-hidden="true" class="absolute bottom-2 left-[5px] top-2 w-px bg-border"></span>
                    <span aria-hidden="true" class="absolute left-[5px] top-2 w-px bg-primary" :style="{ height: `calc((100% - 1rem) * ${progress})` }"></span>

                    @foreach ($journey as $index => $step)
                        <li
                            wire:key="journey-{{ $index }}"
                            x-data="{ v: false }"
                            x-intersect.once.margin.-15%="v = true"
                            class="relative grid gap-1 pb-9 pl-10 last:pb-0 sm:grid-cols-[140px_1fr] sm:gap-6"
                        >
                            <span aria-hidden="true" class="absolute left-0 top-1.5 size-[11px] rounded-full border border-stone bg-surface transition-colors duration-500" :class="v && '!border-primary !bg-primary'"></span>
                            <span class="pt-px text-sm font-medium text-primary">{{ $step['when'] }}</span>
                            <div>
                                <h3 class="text-lg font-semibold tracking-tight">{{ $step['title'] }}</h3>
                                <p class="mt-1.5 leading-relaxed text-secondary/60">{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ───────────── Impact ───────────── --}}
        <section id="impact" class="scroll-mt-20 bg-secondary text-tertiary">
            <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                    <div class="lg:col-span-6">
                        <p class="label-sm text-primary">06 · Impact</p>
                        <h2 class="font-serif mt-4 text-[32px] leading-[1.2] md:text-headline-md">Laying the foundations of organised retail laundry.</h2>
                        <p class="mt-4 max-w-xl text-body-lg text-tertiary/70">From India’s earliest self-service laundromats to nationwide franchise chains, helping move commercial garment care into modern, standardised retail outlets.</p>
                    </div>

                    <figure class="overflow-hidden rounded-2xl border border-tertiary/15 bg-secondary lg:col-span-6">
                        <img
                            src="{{ asset('images/impact-retail.webp') }}"
                            alt="Modern organised commercial retail laundry interior with stainless-steel washers and neatly folded white towels"
                            width="1248"
                            height="832"
                            loading="lazy"
                            class="block aspect-[3/2] w-full object-cover"
                        >
                    </figure>
                </div>

                <ol class="mt-12 grid gap-4 md:grid-cols-3">
                    @foreach ($milestones as $index => $milestone)
                        <li wire:key="milestone-{{ $index }}" class="flex flex-col rounded-xl border border-tertiary/10 p-6 md:p-7">
                            <span class="font-display text-5xl leading-none text-primary">{{ $milestone['year'] }}</span>
                            <h3 class="mt-6 text-lg font-semibold tracking-tight">{{ $milestone['title'] }}</h3>
                            <p class="mt-1 text-sm text-stone">{{ $milestone['place'] }}</p>
                            <p class="mt-3 leading-relaxed text-tertiary/70">{{ $milestone['body'] }}</p>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-12 grid gap-10 border-t border-tertiary/10 pt-10 lg:grid-cols-2">
                    <div x-data="{ v: false }" x-intersect.once="v = true">
                        <p class="text-sm font-medium text-stone">Speed Queen-equipped retail stores</p>
                        <div class="mt-4 space-y-3">
                            @foreach ([['Pre-pandemic', '~1,000', 20, 'bg-stone/40', 0], ['Today', '5,000+', 100, 'bg-primary', 300]] as [$label, $value, $width, $color, $delay])
                                <div wire:key="bar-{{ $loop->index }}" class="flex items-center gap-4">
                                    <span class="w-24 shrink-0 text-sm text-stone">{{ $label }}</span>
                                    <div class="h-9 flex-1 rounded-full bg-tertiary/5">
                                        <div class="flex h-full items-center justify-end rounded-full pr-4 text-sm font-medium transition-[width] duration-[1500ms] ease-out {{ $color }}" style="transition-delay: {{ $delay }}ms" :style="{ width: (v ? {{ $width }} : 0) + '%' }">{{ $value }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-medium text-stone">The franchise model he helped enable</p>
                        <p class="mt-4 leading-relaxed text-tertiary/70">UClean’s launch helped prove organised retail laundry could work as a franchise paving the way for a wave of national chains.</p>
                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($franchises as $franchise)
                                <li wire:key="franchise-{{ $loop->index }}" class="rounded-full border border-tertiary/15 px-4 py-1.5 text-sm">{{ $franchise }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── JENSEN today ───────────── --}}
        <section id="jensen" class="mx-auto max-w-[1200px] scroll-mt-20 px-5 py-20 md:px-8 md:py-28" x-data="{ sector: 'hospitality' }">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                <div class="lg:col-span-6">
                    <p class="label-sm text-primary">07 · JENSEN today</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Industrial laundry, done right</h2>
                    <p class="mt-4 max-w-xl text-body-lg text-secondary/65">At JENSEN, his aim is to help hotels, hospitals, and institutions adopt automation, energy efficiency, and water conservation without compromising profitability.</p>
                </div>

                <figure class="overflow-hidden rounded-2xl border border-border bg-surface shadow-sm lg:col-span-6">
                    <img
                        src="{{ asset('images/jensen-industrial.webp') }}"
                        alt="Automated industrial tunnel washer and flatwork ironer line processing crisp white linens"
                        width="1248"
                        height="832"
                        loading="lazy"
                        class="block aspect-[3/2] w-full object-cover"
                    >
                </figure>
            </div>

            {{-- Priorities --}}
            <div class="mt-12 grid gap-4 md:grid-cols-3">
                @foreach ($priorities as $index => $priority)
                    <article wire:key="priority-{{ $index }}" class="card p-6 md:p-7">
                        <span class="label-sm text-primary">Priority {{ $index + 1 }}</span>
                        <h3 class="mt-3 text-lg font-semibold tracking-tight">{{ $priority['title'] }}</h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-secondary/60">{{ $priority['body'] }}</p>
                    </article>
                @endforeach
            </div>

            {{-- Sectors --}}
            <div class="mt-16 grid gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-4">
                    <h3 class="text-xl font-semibold tracking-tight">Sectors served</h3>
                    <p class="mt-2 text-secondary/60">Choose a sector to see how JENSEN systems help.</p>
                    <div class="mt-6 flex flex-wrap gap-2 lg:flex-col lg:items-stretch" role="tablist" aria-label="Sectors">
                        @foreach ($sectors as $key => $sector)
                            <button
                                type="button"
                                role="tab"
                                wire:key="sector-tab-{{ $key }}"
                                @click="sector = '{{ $key }}'"
                                :aria-selected="sector === '{{ $key }}'"
                                :class="sector === '{{ $key }}' ? 'border-secondary bg-secondary text-tertiary' : 'border-border text-secondary/70 hover:border-secondary/40'"
                                class="flex items-center justify-between gap-4 rounded-full border px-5 py-2.5 text-sm font-medium transition-colors lg:rounded-xl lg:py-3.5"
                            >
                                {{ $sector['label'] }}
                                <span class="hidden lg:inline" aria-hidden="true">→</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-8">
                    @foreach ($sectors as $key => $sector)
                        <article
                            wire:key="sector-panel-{{ $key }}"
                            x-show="sector === '{{ $key }}'"
                            x-transition:enter="transition duration-300 ease-out"
                            x-transition:enter-start="opacity-0 translate-y-2"
                            x-transition:enter-end="opacity-100 translate-y-0"
                            @if (! $loop->first) x-cloak @endif
                            class="card h-full p-6 md:p-10"
                            role="tabpanel"
                        >
                            <span class="label-sm text-primary">{{ $sector['label'] }}</span>
                            <h4 class="font-serif mt-3 text-2xl leading-tight md:text-3xl">{{ $sector['title'] }}</h4>
                            <p class="mt-3 text-secondary/65">{{ $sector['body'] }}</p>
                            <ul class="mt-6 space-y-3">
                                @foreach ($sector['points'] as $point)
                                    <li wire:key="sector-{{ $key }}-point-{{ $loop->index }}" class="flex items-start gap-3">
                                        <svg class="mt-0.5 size-5 shrink-0 text-primary" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" /></svg>
                                        <span>{{ $point }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Awards & recognition ───────────── --}}
        <section id="awards" class="scroll-mt-20 border-t border-border bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
                <div class="max-w-2xl">
                    <p class="label-sm text-primary">08 · Awards</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Recognition</h2>
                    <p class="mt-4 text-secondary/60">Acknowledgement of his contribution to India’s laundry industry.</p>
                </div>

                <ul class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($awards as $index => $award)
                        <li wire:key="award-{{ $index }}" class="group flex flex-col overflow-hidden rounded-xl border border-border bg-surface transition-colors hover:border-secondary/30">
                            <div class="aspect-[4/3] overflow-hidden bg-neutral">
                                <img
                                    src="{{ asset($award['image']) }}"
                                    alt="{{ $award['imageAlt'] }}"
                                    loading="lazy"
                                    class="size-full object-cover {{ $award['imagePosition'] }} transition-transform duration-500 group-hover:scale-[1.03]"
                                >
                            </div>
                            <div class="flex flex-1 flex-col p-6">
                                <p class="label-sm text-primary">{{ $award['year'] }}</p>
                                <h3 class="mt-2 text-xl font-semibold tracking-tight">{{ $award['title'] }}</h3>
                                <p class="mt-1 text-sm text-stone">{{ $award['by'] }}</p>
                                <p class="mt-3 leading-relaxed text-secondary/65">{{ $award['body'] }}</p>
                                @if ($award['url'])
                                    <a href="{{ $award['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-auto inline-flex items-center gap-1.5 pt-5 text-sm font-medium transition-colors hover:text-primary">
                                        {{ $award['linkLabel'] }}
                                        <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Gallery (auto-playing carousel) ───────────── --}}
        @include('partials.gallery', ['label' => '09 · Gallery'])

        {{-- ───────────── Media (auto-sliding press strip) ───────────── --}}
        @include('partials.media-slider', ['label' => '10 · Media'])

        {{-- ───────────── Vision + contact call-to-action ───────────── --}}
        <section id="contact" class="scroll-mt-20 px-5 pb-20 md:px-8 md:pb-28">
            <div class="mx-auto max-w-[1200px] rounded-2xl bg-secondary px-6 py-14 text-tertiary md:px-14 md:py-20">
                <p class="label-sm text-primary">The goal</p>
                <p class="mt-5 max-w-3xl text-3xl font-medium leading-tight tracking-tight md:text-[44px]">“Make India a benchmark market for sustainable commercial laundry.”</p>
                <div class="mt-10 flex flex-col gap-6 border-t border-tertiary/10 pt-8 md:flex-row md:items-center md:justify-between">
                    <p class="max-w-lg text-tertiary/70">Planning a centralised laundry hub, upgrading a hotel or hospital operation, or building a retail laundry brand? Start the conversation.</p>
                    <button type="button" @click="$dispatch('open-contact')" class="btn-accent shrink-0 self-start md:self-auto">Send a message <span aria-hidden="true">→</span></button>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site.footer')

    @include('partials.site.contact-modal')
</div>
