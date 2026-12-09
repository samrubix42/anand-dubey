<div class="overflow-x-clip">
    {{-- ───────────── Navigation (with scroll-spy) ───────────── --}}
    <header
        x-data="{
            scrolled: false,
            open: false,
            active: '',
            sections: @js(array_map(fn ($href) => ltrim($href, '#'), array_values($navigation))),
            update() {
                this.scrolled = window.scrollY > 8;
                this.active = '';
                for (const id of this.sections) {
                    const el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top <= 140) this.active = id;
                }
            }
        }"
        x-init="update()"
        @scroll.window.throttle.80ms="update()"
        :class="scrolled || open ? '!border-border' : ''"
        class="fixed inset-x-0 top-0 z-50 border-b border-transparent bg-neutral/85 text-secondary backdrop-blur-md transition-colors duration-300"
    >
        <nav class="mx-auto flex h-16 max-w-[1200px] items-center justify-between px-5 md:h-[72px] md:px-8">
            <a href="#top" class="text-lg font-semibold tracking-tight">Anand Dubey<span class="text-primary">.</span></a>

            <ul class="hidden items-center gap-1 md:flex">
                @foreach ($navigation as $label => $href)
                    <li wire:key="nav-{{ $label }}">
                        <a
                            href="{{ $href }}"
                            :class="active === '{{ ltrim($href, '#') }}' ? 'bg-secondary/[0.06] text-secondary' : 'text-secondary/60 hover:text-secondary'"
                            class="rounded-full px-4 py-2 text-[15px] transition-colors"
                        >{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <button type="button" @click="$dispatch('open-contact')" class="btn-primary !hidden !h-10 !px-5 !text-sm md:!inline-flex">Get in touch</button>

            <button type="button" class="flex size-10 items-center justify-center rounded-full border border-border md:hidden" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path x-show="!open" d="M4 8h16M4 16h16" />
                    <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </nav>

        <div x-show="open" x-cloak x-collapse class="border-t border-border md:hidden">
            <ul class="flex flex-col px-5 py-4">
                @foreach ($navigation as $label => $href)
                    <li wire:key="mobile-nav-{{ $label }}">
                        <a href="{{ $href }}" @click="open = false" class="flex items-center justify-between py-3 text-xl font-medium tracking-tight">
                            {{ $label }} <span class="text-stone" aria-hidden="true">→</span>
                        </a>
                    </li>
                @endforeach
                <li class="pt-3">
                    <button type="button" @click="open = false; $dispatch('open-contact')" class="btn-primary w-full justify-center">Get in touch</button>
                </li>
            </ul>
        </div>
    </header>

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
        <section id="about" class="mx-auto max-w-[1200px] scroll-mt-20 px-5 py-20 md:px-8 md:py-28">
            <header class="max-w-3xl">
                <p class="label-sm text-primary">01 · About</p>
                <h2 class="font-serif mt-4 text-[30px] leading-[1.2] md:text-[40px]">A business leader who helped turn laundry into an organised industry in India.</h2>
            </header>

            <div class="mt-12 grid gap-12 lg:grid-cols-2 lg:gap-20">
                <div class="space-y-5 text-lg leading-relaxed text-secondary/70">
                    <p>Anand Dubey is widely recognised for modernizing India’s commercial and retail laundry sector.</p>
                    <p>After an MBA and roles at Godrej &amp; Boyce and KOHLER, he became Alliance Laundry Systems’ first employee in India in 2014 and spent eleven years building its dealer networks and the retail franchise model.</p>
                    <p>Since June 2025 he has led JENSEN Group in India and South Asia, focused on industrial and large on-premise laundry for healthcare, hospitality and industrial customers.</p>
                </div>

                <div>
                    <h3 class="label-sm pb-4 text-stone">At a glance</h3>
                    <dl class="grid gap-x-10 sm:grid-cols-2">
                        @foreach ($facts as $label => $value)
                            <div
                                wire:key="fact-{{ $loop->index }}"
                                @class(['border-t border-border py-4', 'sm:col-span-2' => $loop->last && count($facts) % 2 === 1])
                            >
                                <dt class="text-sm text-stone">{{ $label }}</dt>
                                <dd class="mt-1 font-medium">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>

            <div class="mt-16 flex flex-col gap-4 border-t border-border pt-8 md:flex-row md:items-center md:gap-10">
                <span class="label-sm shrink-0 text-stone">Worked with</span>
                <ul class="flex flex-wrap gap-x-8 gap-y-2">
                    @foreach ($brands as $brand)
                        <li wire:key="brand-{{ $loop->index }}" class="text-[15px] font-medium text-secondary/45">{{ $brand }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Expertise ───────────── --}}
        <section class="border-y border-border bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
                <div class="max-w-2xl">
                    <p class="label-sm text-primary">02 · Expertise</p>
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
                    <p class="label-sm text-primary">03 · Career</p>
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
                        <p class="label-sm text-primary">04 · Journey</p>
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
                        <p class="label-sm text-primary">05 · Impact</p>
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
                    <p class="label-sm text-primary">06 · JENSEN today</p>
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
            <div class="mx-auto grid max-w-[1200px] gap-10 px-5 py-20 md:px-8 md:py-28 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-4">
                    <p class="label-sm text-primary">07 · Awards</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Recognition</h2>
                    <p class="mt-4 text-secondary/60">Acknowledgement of his contribution to India’s laundry industry.</p>
                </div>

                <ul @class(['grid gap-4 lg:col-span-8', 'md:grid-cols-2' => count($awards) > 1])>
                    @foreach ($awards as $index => $award)
                        <li wire:key="award-{{ $index }}" class="flex gap-5 rounded-xl border border-border p-6 md:p-8">
                            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary" aria-hidden="true">
                                <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6" /><path d="m8.5 13.9-1.5 7.1 5-3 5 3-1.5-7.1" /></svg>
                            </span>
                            <div>
                                <span class="text-sm font-medium text-primary">{{ $award['year'] }}</span>
                                <h3 class="mt-1 text-xl font-semibold tracking-tight">{{ $award['title'] }}</h3>
                                <p class="mt-1 text-sm text-stone">{{ $award['by'] }}</p>
                                <p class="mt-3 leading-relaxed text-secondary/65">{{ $award['body'] }}</p>
                                @if ($award['url'])
                                    <a href="{{ $award['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium transition-colors hover:text-primary">
                                        Read the feature
                                        <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Media ───────────── --}}
        <section id="media" class="mx-auto max-w-[1200px] scroll-mt-20 px-5 py-20 md:px-8 md:py-28">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="max-w-2xl">
                    <p class="label-sm text-primary">08 · Media</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">In the press</h2>
                </div>
                <p class="max-w-xs text-sm text-secondary/60">Interviews and features. Each opens in a new tab.</p>
            </div>

            <ul class="mt-12 divide-y divide-border border-y border-border">
                @foreach ($media as $index => $item)
                    <li wire:key="media-{{ $index }}">
                        <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="group grid gap-2 py-6 transition-colors md:grid-cols-[180px_1fr_auto] md:items-center md:gap-8">
                            <span class="text-sm">
                                <span class="font-medium text-secondary">{{ $item['outlet'] }}</span>
                                <span class="block text-stone">{{ $item['type'] }} · {{ $item['date'] }}</span>
                            </span>
                            <span class="text-lg font-medium tracking-tight transition-colors group-hover:text-primary md:text-xl">{{ $item['title'] }}</span>
                            <span class="hidden size-10 items-center justify-center rounded-full border border-border transition-colors group-hover:border-primary group-hover:bg-primary group-hover:text-tertiary md:flex" aria-hidden="true">
                                <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 3h7v7M13 3 4 12" /></svg>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>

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

    {{-- ───────────── Footer ───────────── --}}
    <footer class="bg-secondary text-tertiary">
        <div class="mx-auto max-w-[1200px] px-5 md:px-8">
            <div class="grid gap-12 py-16 md:grid-cols-12 md:gap-8">
                <div class="md:col-span-5">
                    <a href="#top" class="text-xl font-semibold tracking-tight">Anand Dubey<span class="text-primary">.</span></a>
                    <p class="mt-3 max-w-xs text-sm leading-relaxed text-tertiary/50">Country Head, India &amp; South Asia at JENSEN Group building India’s modern laundry industry.</p>
                </div>

                <nav class="md:col-span-4" aria-label="Footer">
                    <h3 class="text-sm font-medium text-tertiary">Explore</h3>
                    <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-2.5">
                        @foreach ($footerLinks as $label => $href)
                            <li wire:key="footer-nav-{{ $label }}"><a href="{{ $href }}" class="text-sm text-tertiary/55 transition-colors hover:text-primary">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="md:col-span-3">
                    <h3 class="text-sm font-medium text-tertiary">Connect</h3>
                    <ul class="mt-4 space-y-2.5">
                        <li><button type="button" @click="$dispatch('open-contact')" class="text-sm text-tertiary/55 transition-colors hover:text-primary">Send a message</button></li>
                        @foreach ([
                            'LinkedIn' => 'https://www.linkedin.com/in/anand-dubey-829aa7148/',
                            'JENSEN Group' => 'https://www.jensen-group.com',
                            'Interview' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/',
                        ] as $label => $url)
                            <li wire:key="footer-link-{{ $loop->index }}">
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm text-tertiary/55 transition-colors hover:text-primary">
                                    {{ $label }}
                                    <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-tertiary/10 py-6 text-[13px] text-tertiary/40 sm:flex-row sm:items-center sm:justify-between">
                <span>© {{ now()->year }} Anand Dubey</span>
                <a href="#top" class="transition-colors hover:text-tertiary">Back to top ↑</a>
            </div>
        </div>
    </footer>

    {{-- ───────────── Contact popup (Livewire form) ───────────── --}}
    <div
        x-data="{ show: false }"
        x-on:open-contact.window="show = true"
        x-on:keydown.escape.window="show = false"
        x-show="show"
        x-cloak
        class="fixed inset-0 z-[60] flex items-end justify-center sm:items-center sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="contact-dialog-title"
    >
        <div x-show="show" x-transition.opacity.duration.300ms @click="show = false" class="absolute inset-0 bg-secondary/60 backdrop-blur-sm"></div>

        <div
            x-data="{ atTop: true }"
            x-init="$watch('show', value => { if (value) { $nextTick(() => { $refs.modalBody.scrollTop = 0; atTop = true; }); } })"
            x-show="show"
            x-trap.noscroll="show"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-6 sm:scale-95"
            class="relative flex max-h-[90svh] w-full max-w-2xl flex-col overflow-hidden rounded-t-2xl border border-border bg-surface text-on-surface shadow-2xl sm:rounded-2xl"
        >
            <div
                :class="atTop ? 'border-transparent' : 'border-border shadow-[0_4px_16px_-8px_rgba(28,25,23,0.08)]'"
                class="flex shrink-0 items-start justify-between gap-6 border-b bg-surface px-6 pt-6 pb-4 transition-[border-color,box-shadow] duration-200 md:px-10 md:pt-8 md:pb-5"
            >
                <div>
                    <span class="label-sm text-primary">Get in touch</span>
                    <h2 id="contact-dialog-title" class="mt-2 font-display text-4xl uppercase leading-none md:text-5xl">Let’s talk laundry<span class="text-primary">.</span></h2>
                </div>
                <button type="button" @click="show = false" class="flex size-10 shrink-0 items-center justify-center rounded-full border border-border transition-colors hover:border-secondary" aria-label="Close">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>

            <div
                x-ref="modalBody"
                @scroll="atTop = $el.scrollTop <= 4"
                class="modal-scroll min-h-0 flex-1 overflow-y-auto overscroll-contain scroll-smooth"
            >
                <livewire:contact-form />
            </div>
        </div>
    </div>
</div>
