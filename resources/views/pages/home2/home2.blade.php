<div class="font-warikoo-sans overflow-x-clip bg-neutral text-on-surface">
    {{-- ───────────── Minimal Transparent-to-White Header ───────────── --}}
    <header
        x-data="{
            scrolled: false,
            open: false,
            active: '',
            sections: @js(array_map(fn ($href) => ltrim($href, '#'), array_values($navigation))),
            update() {
                this.scrolled = window.scrollY > 40;
                this.active = '';
                for (const id of this.sections) {
                    const el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top <= 140) this.active = id;
                }
            }
        }"
        x-init="update()"
        @scroll.window.throttle.80ms="update()"
        :class="scrolled || open ? 'border-border bg-surface/95 text-secondary backdrop-blur-md' : 'border-transparent bg-transparent text-tertiary'"
        class="fixed inset-x-0 top-0 z-50 border-b transition-colors duration-300"
    >
        <nav class="mx-auto flex h-16 max-w-[1200px] items-center justify-between px-5 md:h-[72px] md:px-8">
            <a href="#top" class="font-warikoo-display text-lg font-medium tracking-tight">
                Anand Dubey<span class="text-primary">.</span>
            </a>

            <ul class="hidden items-center gap-1 md:flex">
                @foreach ($navigation as $label => $href)
                    <li wire:key="h2-nav-{{ $label }}">
                        <a
                            href="{{ $href }}"
                            :class="scrolled
                                ? (active === '{{ ltrim($href, '#') }}' ? 'text-secondary font-medium' : 'text-secondary/65 hover:text-secondary')
                                : (active === '{{ ltrim($href, '#') }}' ? 'text-tertiary font-medium' : 'text-tertiary/75 hover:text-tertiary')"
                            class="px-3.5 py-2 text-[15px] transition-colors"
                        >{{ $label }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="hidden items-center gap-3 md:flex">
                <button
                    type="button"
                    @click="$dispatch('open-contact')"
                    :class="scrolled ? 'bg-secondary text-tertiary hover:bg-primary' : 'bg-primary text-tertiary hover:bg-primary-hover'"
                    class="inline-flex h-10 items-center gap-2 rounded-[4px] px-4 text-sm font-normal transition-colors"
                >
                    Get in touch
                </button>
            </div>

            <button
                type="button"
                class="flex size-10 items-center justify-center rounded-[4px] border md:hidden"
                :class="scrolled || open ? 'border-border text-secondary' : 'border-tertiary/25 text-tertiary'"
                @click="open = !open"
                :aria-expanded="open"
                aria-label="Toggle menu"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round">
                    <path x-show="!open" d="M4 8h16M4 16h16" />
                    <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </nav>

        <div x-show="open" x-cloak x-collapse class="border-t border-border bg-surface text-secondary md:hidden">
            <ul class="flex flex-col px-5 py-4">
                @foreach ($navigation as $label => $href)
                    <li wire:key="h2-mobile-nav-{{ $label }}">
                        <a href="{{ $href }}" @click="open = false" class="flex items-center justify-between py-3 text-base font-normal">
                            {{ $label }} <span class="text-stone" aria-hidden="true">→</span>
                        </a>
                    </li>
                @endforeach
                <li class="pt-3">
                    <button type="button" @click="open = false; $dispatch('open-contact')" class="inline-flex h-10 w-full items-center justify-center rounded-[4px] bg-secondary px-4 text-sm text-tertiary transition-colors hover:bg-primary">
                        Get in touch
                    </button>
                </li>
            </ul>
        </div>
    </header>

    <main>
        {{-- ───────────── Warikoo-Style Hero Over Dark Studio Background + Crisp Cutout Portrait ───────────── --}}
        <section id="top" class="relative overflow-hidden bg-secondary text-tertiary">
            <img
                src="{{ asset('images/home2-hero-bg.webp') }}"
                alt=""
                aria-hidden="true"
                width="1344"
                height="756"
                class="pointer-events-none absolute inset-0 h-full w-full object-cover"
            >

            <div class="relative mx-auto grid max-w-[1200px] items-end gap-8 px-5 pt-28 md:px-8 md:pt-32 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7 lg:self-center lg:pb-16">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">
                        Country Head · India &amp; South Asia · JENSEN Group
                    </p>

                    <h1 class="font-warikoo-display mt-5 text-[clamp(2.85rem,5.8vw,5.5rem)] font-normal leading-[0.98] tracking-[-0.03em] text-tertiary">
                        Building India’s<br>laundry future<span class="text-primary">.</span>
                    </h1>

                    <p class="mt-6 max-w-lg text-base font-light leading-[1.75] text-tertiary/80 md:text-lg">
                        Two decades shaping India’s commercial laundry sector — from self-service laundromats and 5,000+ retail stores to automated industrial systems for hotels, hospitals, and Indian Railways.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <button type="button" @click="$dispatch('open-contact')" class="inline-flex h-10 items-center gap-2 rounded-[4px] bg-primary px-5 text-sm font-normal text-tertiary transition-colors hover:bg-primary-hover">
                            Get in touch <span aria-hidden="true">→</span>
                        </button>
                        <a href="#about" class="inline-flex h-10 items-center gap-2 rounded-[4px] border border-tertiary/30 px-5 text-sm font-normal text-tertiary transition-colors hover:border-tertiary hover:bg-tertiary hover:text-secondary">
                            Explore his story
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <img
                        src="{{ asset('images/anand-dubey.webp') }}"
                        alt="Anand Dubey, Country Head for India and South Asia at JENSEN Group"
                        width="864"
                        height="1152"
                        fetchpriority="high"
                        class="mx-auto block h-auto max-h-[min(74svh,640px)] w-auto lg:ml-auto lg:mr-0"
                    >
                </div>
            </div>
        </section>

        {{-- ───────────── Centered Credibility Bar ───────────── --}}
        <section aria-label="Organisations worked with" class="border-b border-border bg-surface py-8">
            <div class="mx-auto max-w-[1200px] px-5 text-center md:px-8">
                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-stone">Experience across leading organisations</p>
                <ul class="mt-4 flex flex-wrap items-center justify-center gap-x-10 gap-y-2.5">
                    @foreach ($brands as $brand)
                        <li wire:key="h2-brand-{{ $loop->index }}" class="text-sm font-normal text-secondary/60">{{ $brand }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── 01 · Clean Editorial Story + Facility Feature + Stat Boxes ───────────── --}}
        <section id="about" class="scroll-mt-20 bg-neutral py-20 md:py-28">
            <div class="mx-auto max-w-[1200px] px-5 md:px-8">
                <div class="grid gap-12 lg:grid-cols-12 lg:items-center lg:gap-16">
                    <div class="lg:col-span-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">01 · The Story</p>
                        <h2 class="mt-4 text-[32px] font-normal leading-[1.15] tracking-[-0.015em] text-secondary md:text-[42px]">
                            Turning commercial laundry into an organised industry.
                        </h2>
                        <div class="mt-6 space-y-4 text-base font-light leading-[1.75] text-secondary/70 md:text-[17px]">
                            <p>After an MBA and roles at Godrej &amp; Boyce and KOHLER, Anand Dubey became Alliance Laundry Systems’ first employee in India in 2014 — spending eleven years building dealer networks and enabling the retail franchise wave.</p>
                            <p>Since June 2025, he serves as Country Head for India and South Asia at JENSEN Group, focused on automated industrial laundry for healthcare, hospitality, and institutions.</p>
                        </div>

                        <blockquote class="mt-8 border-l-2 border-primary pl-5">
                            <p class="text-lg font-light leading-relaxed text-secondary">“We bring best laundry technology and global best practices tailored to India’s unique needs.”</p>
                            <footer class="mt-2.5 text-xs text-stone">
                                Anand Dubey, <a href="https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/" target="_blank" rel="noopener noreferrer" class="underline decoration-border underline-offset-4 hover:text-primary">Clean India Journal</a>, Nov 2025
                            </footer>
                        </blockquote>
                    </div>

                    <div class="space-y-4 lg:col-span-6">
                        <figure class="overflow-hidden rounded-lg border border-border bg-surface">
                            <img
                                src="{{ asset('images/home2-facility.webp') }}"
                                alt="Anand Dubey inside a modern commercial and industrial laundry facility"
                                width="1248"
                                height="832"
                                loading="lazy"
                                class="block aspect-[3/2] w-full object-cover"
                            >
                        </figure>

                        <dl class="grid gap-4 rounded-lg border border-border bg-surface p-5 sm:grid-cols-3">
                            @foreach ($facts as $label => $value)
                                <div wire:key="h2-fact-{{ $loop->index }}">
                                    <dt class="text-[11px] font-semibold uppercase tracking-[0.1em] text-stone">{{ $label }}</dt>
                                    <dd class="mt-1 text-sm font-normal text-secondary">{{ $value }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>

                {{-- Clean Stat Cards --}}
                <dl class="mt-16 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($stats as $index => $stat)
                        <div
                            wire:key="h2-stat-{{ $index }}"
                            x-data="{
                                current: 0,
                                target: {{ $stat['value'] }},
                                animate() {
                                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { this.current = this.target; return; }
                                    const start = performance.now();
                                    const tick = (now) => {
                                        const p = Math.min((now - start) / 1300, 1);
                                        this.current = Math.round(this.target * (1 - Math.pow(1 - p, 3)));
                                        if (p < 1) requestAnimationFrame(tick);
                                    };
                                    requestAnimationFrame(tick);
                                }
                            }"
                            x-intersect.once="animate()"
                            class="flex flex-col justify-between gap-3 rounded-lg border border-border bg-surface p-6"
                        >
                            <dd class="font-warikoo-display text-4xl font-normal tracking-tight text-secondary md:text-[48px]">
                                <span x-text="current.toLocaleString('en-IN')">{{ number_format($stat['value']) }}</span><span class="text-primary">{{ $stat['suffix'] }}</span>
                            </dd>
                            <dt class="text-sm font-light leading-snug text-secondary/65">{{ $stat['label'] }}</dt>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ───────────── 02 · Expertise: Sticky Intro + Architectural 2×2 Matrix ───────────── --}}
        <section class="border-y border-border bg-surface py-20 md:py-28">
            <div class="mx-auto grid max-w-[1200px] gap-12 px-5 md:px-8 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-4">
                    <div class="lg:sticky lg:top-28">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">02 · Capabilities</p>
                        <h2 class="mt-4 text-[32px] font-normal leading-[1.15] tracking-[-0.015em] text-secondary md:text-[42px]">
                            What he brings to the table.
                        </h2>
                        <p class="mt-4 text-base font-light leading-[1.75] text-secondary/65">
                            Commercial foundations built at multinationals and sharpened across two decades of building India’s laundry market.
                        </p>
                        <button type="button" @click="$dispatch('open-contact')" class="mt-6 inline-flex items-center gap-1.5 text-sm font-normal text-primary transition-colors hover:text-primary-hover">
                            Discuss a partnership <span aria-hidden="true">→</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div class="grid gap-px overflow-hidden rounded-lg border border-border bg-border sm:grid-cols-2">
                        @foreach ($expertise as $index => $item)
                            <article wire:key="h2-expertise-{{ $index }}" class="bg-surface p-7 transition-colors hover:bg-neutral/60 md:p-9">
                                <span class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">0{{ $index + 1 }}</span>
                                <h3 class="mt-5 text-xl font-medium tracking-tight text-secondary">{{ $item['title'] }}</h3>
                                <p class="mt-2.5 text-sm font-light leading-[1.75] text-secondary/70">{{ $item['body'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── 03 · Career: Stepper Track + Clean Editorial Spotlight + Ledger ───────────── --}}
        <section id="career" class="scroll-mt-20 bg-neutral py-20 md:py-28">
            <div class="mx-auto max-w-[1200px] px-5 md:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">03 · Career</p>
                    <h2 class="mt-3 text-[32px] font-normal leading-[1.15] tracking-[-0.015em] text-secondary md:text-[46px]">Three chapters</h2>
                    <p class="mt-3 text-base font-light text-secondary/65">Select a stage along the timeline to view the mandate and outcomes.</p>
                </div>

                {{-- Connected Horizontal Stepper --}}
                <div class="relative mt-12">
                    <div aria-hidden="true" class="absolute inset-x-16 top-4 hidden h-px bg-border md:block"></div>

                    <div class="grid gap-4 md:grid-cols-3" role="tablist" aria-label="Career chapters">
                        @foreach ($chapters as $key => $chapter)
                            @php($isSelected = $selectedChapter === $key)
                            <button
                                wire:key="h2-chapter-{{ $key }}"
                                type="button"
                                role="tab"
                                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                                wire:click="selectChapter('{{ $key }}')"
                                @class([
                                    'group relative flex flex-col items-start rounded-lg border p-5 text-left transition-colors md:items-center md:border-transparent md:bg-transparent md:p-0 md:text-center',
                                    'border-secondary bg-surface' => $isSelected,
                                    'border-border bg-surface/70' => ! $isSelected,
                                ])
                            >
                                <span @class([
                                    'relative z-10 flex size-8 items-center justify-center rounded-full border text-xs font-semibold transition-colors',
                                    'border-primary bg-primary text-tertiary' => $isSelected,
                                    'border-border bg-surface text-stone group-hover:border-secondary group-hover:text-secondary' => ! $isSelected,
                                ])>
                                    0{{ $loop->iteration }}
                                </span>

                                <span @class([
                                    'mt-3 text-xs font-semibold uppercase tracking-[0.12em]',
                                    'text-primary' => $isSelected,
                                    'text-stone' => ! $isSelected,
                                ])>{{ $chapter['period'] }}</span>

                                <span @class([
                                    'mt-1 text-lg font-medium tracking-tight transition-colors',
                                    'text-secondary' => $isSelected,
                                    'text-secondary/60 group-hover:text-secondary' => ! $isSelected,
                                ])>{{ $chapter['company'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                @php($activeChapter = $chapters[$selectedChapter])
                <article class="relative mt-8 rounded-lg border border-border bg-surface p-6 md:p-10" role="tabpanel">
                    <div class="grid gap-8 lg:grid-cols-12 lg:items-start lg:gap-12">
                        <div class="lg:col-span-6">
                            <span class="inline-flex rounded-full bg-neutral px-3 py-1 text-xs text-secondary">{{ $activeChapter['location'] }}</span>
                            <h3 class="mt-4 text-2xl font-normal leading-snug text-secondary md:text-[32px]">{{ $activeChapter['role'] }}</h3>
                            <p class="mt-1 text-sm text-stone">{{ $activeChapter['company'] }} · {{ $activeChapter['period'] }}</p>
                            <p class="mt-5 text-base font-light leading-[1.75] text-secondary/75">{{ $activeChapter['summary'] }}</p>
                        </div>

                        <div class="border-l-2 border-primary pl-6 lg:col-span-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Key outcomes</p>
                            <ul class="mt-4 space-y-4">
                                @foreach ($activeChapter['highlights'] as $index => $highlight)
                                    <li wire:key="h2-hl-{{ $selectedChapter }}-{{ $index }}" class="flex items-start gap-3 text-sm font-light leading-relaxed text-secondary/80 md:text-[15px]">
                                        <span class="mt-0.5 text-xs font-semibold text-primary">0{{ $index + 1 }}</span>
                                        <span>{{ $highlight }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div wire:loading.flex wire:target="selectChapter" class="absolute inset-0 items-center justify-center rounded-lg bg-surface/80">
                        <span class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Loading…</span>
                    </div>
                </article>

                {{-- Chronological Ledger (3-column clean rows) --}}
                <div class="mt-16">
                    <div class="flex flex-col gap-2 pb-5 md:flex-row md:items-end md:justify-between">
                        <h3 class="text-2xl font-normal text-secondary">Year by year</h3>
                        <p class="text-sm font-light text-stone">Key milestones from first hire to industrial scale.</p>
                    </div>

                    <ol class="divide-y divide-border border-y border-border bg-surface px-5 md:px-8">
                        @foreach ($journey as $index => $step)
                            <li wire:key="h2-journey-{{ $index }}" class="grid gap-2 py-5 md:grid-cols-[150px_260px_1fr] md:items-baseline md:gap-8">
                                <span class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">{{ $step['when'] }}</span>
                                <h4 class="text-base font-medium text-secondary">{{ $step['title'] }}</h4>
                                <p class="text-sm font-light leading-relaxed text-secondary/70">{{ $step['body'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

        {{-- ───────────── 04 · Impact: Split Magazine Spread on Charcoal ───────────── --}}
        <section id="impact" class="scroll-mt-20 bg-secondary py-20 text-tertiary md:py-28">
            <div class="mx-auto grid max-w-[1200px] gap-12 px-5 md:px-8 lg:grid-cols-12 lg:items-start lg:gap-14">
                <div class="lg:col-span-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">04 · Impact</p>
                    <h2 class="mt-4 text-[32px] font-normal leading-[1.15] tracking-[-0.015em] text-tertiary md:text-[44px]">
                        Laying the foundations of organised retail laundry.
                    </h2>
                    <p class="mt-4 text-base font-light leading-[1.75] text-tertiary/70">
                        From India’s earliest self-service laundromats to multi-city franchise networks, shifting garment care into standardised retail stores.
                    </p>

                    <ol class="mt-10 divide-y divide-tertiary/15 border-y border-tertiary/15">
                        @foreach ($milestones as $index => $milestone)
                            <li wire:key="h2-milestone-{{ $index }}" class="grid grid-cols-[64px_1fr] gap-4 py-5">
                                <span class="font-warikoo-display text-2xl font-normal text-primary">{{ $milestone['year'] }}</span>
                                <div>
                                    <h3 class="text-base font-medium text-tertiary">{{ $milestone['title'] }} <span class="font-light text-stone">· {{ $milestone['place'] }}</span></h3>
                                    <p class="mt-1 text-sm font-light leading-relaxed text-tertiary/70">{{ $milestone['body'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>

                    <div class="mt-8">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Franchise ecosystem enabled</p>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($franchises as $franchise)
                                <li wire:key="h2-franchise-{{ $loop->index }}" class="rounded-full border border-tertiary/20 px-3.5 py-1 text-xs font-normal text-tertiary/90">{{ $franchise }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="space-y-6 lg:col-span-7">
                    <figure class="overflow-hidden rounded-lg border border-tertiary/15">
                        <img
                            src="{{ asset('images/impact-retail.webp') }}"
                            alt="Modern organised commercial retail laundry interior"
                            width="1248"
                            height="832"
                            loading="lazy"
                            class="block aspect-[3/2] w-full object-cover"
                        >
                    </figure>

                    <div x-data="{ v: false }" x-intersect.once="v = true" class="rounded-lg border border-tertiary/15 bg-tertiary/[0.04] p-6 md:p-8">
                        <div class="flex flex-wrap items-baseline justify-between gap-2">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Speed Queen-equipped retail stores</p>
                            <span class="text-xs font-medium text-primary">5× nationwide growth</span>
                        </div>

                        <div class="mt-5 space-y-4">
                            @foreach ([['Pre-pandemic', '~1,000', 20, 'bg-stone/40', 0], ['Today', '5,000+', 100, 'bg-primary', 250]] as [$label, $value, $width, $color, $delay])
                                <div wire:key="h2-bar-{{ $loop->index }}" class="flex items-center gap-4">
                                    <span class="w-24 shrink-0 text-xs text-stone">{{ $label }}</span>
                                    <div class="h-8 flex-1 rounded-[4px] bg-tertiary/10">
                                        <div class="flex h-full items-center justify-end rounded-[4px] pr-3 text-xs font-medium text-tertiary transition-[width] duration-[1400ms] ease-out {{ $color }}" style="transition-delay: {{ $delay }}ms" :style="{ width: (v ? {{ $width }} : 0) + '%' }">{{ $value }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── 05 · JENSEN Today: Feature Banner + Underline Sector Tabs ───────────── --}}
        <section id="jensen" class="scroll-mt-20 border-b border-border bg-surface py-20 md:py-28" x-data="{ sector: 'hospitality' }">
            <div class="mx-auto max-w-[1200px] px-5 md:px-8">
                <div class="overflow-hidden rounded-lg border border-border bg-neutral/40 lg:grid lg:grid-cols-12">
                    <div class="flex flex-col justify-between p-6 md:p-10 lg:col-span-6">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">05 · JENSEN today</p>
                            <h2 class="mt-3 text-[32px] font-normal leading-[1.15] tracking-[-0.015em] text-secondary md:text-[42px]">
                                Industrial laundry, done right.
                            </h2>
                            <p class="mt-4 text-base font-light leading-[1.75] text-secondary/70">
                                At JENSEN Group, his focus is helping hotels, hospitals, and large institutions adopt automation, energy efficiency, and water conservation without sacrificing profitability.
                            </p>
                        </div>

                        <ul class="mt-8 divide-y divide-border border-t border-border">
                            @foreach ($priorities as $index => $priority)
                                <li wire:key="h2-priority-{{ $index }}" class="py-4">
                                    <span class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">0{{ $index + 1 }} · {{ $priority['title'] }}</span>
                                    <p class="mt-1 text-sm font-light leading-relaxed text-secondary/70">{{ $priority['body'] }}</p>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="lg:col-span-6">
                        <img
                            src="{{ asset('images/jensen-industrial.webp') }}"
                            alt="Automated industrial tunnel washer and flatwork ironer facility"
                            width="1248"
                            height="832"
                            loading="lazy"
                            class="block h-full min-h-[300px] w-full object-cover"
                        >
                    </div>
                </div>

                {{-- Warikoo Underline Tab Bar for Sectors --}}
                <div class="mt-16">
                    <div class="flex flex-col gap-4 border-b border-border md:flex-row md:items-end md:justify-between">
                        <div class="pb-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Sectors served</p>
                            <h3 class="mt-1 text-2xl font-normal text-secondary">Tailored systems by industry</h3>
                        </div>

                        <div class="flex gap-6 overflow-x-auto" role="tablist" aria-label="Sectors">
                            @foreach ($sectors as $key => $sector)
                                <button
                                    wire:key="h2-sector-tab-{{ $key }}"
                                    type="button"
                                    role="tab"
                                    @click="sector = '{{ $key }}'"
                                    :aria-selected="sector === '{{ $key }}'"
                                    :class="sector === '{{ $key }}' ? 'border-primary text-secondary font-medium' : 'border-transparent text-stone hover:text-secondary'"
                                    class="-mb-px shrink-0 border-b-2 pb-4 text-sm transition-colors"
                                >
                                    {{ $sector['label'] }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="pt-8">
                        @foreach ($sectors as $key => $sector)
                            <article
                                wire:key="h2-sector-panel-{{ $key }}"
                                x-show="sector === '{{ $key }}'"
                                @if (! $loop->first) x-cloak @endif
                                class="grid gap-8 lg:grid-cols-12 lg:items-center"
                                role="tabpanel"
                            >
                                <div class="lg:col-span-6">
                                    <h4 class="text-2xl font-normal text-secondary md:text-[32px]">{{ $sector['title'] }}</h4>
                                    <p class="mt-3 text-base font-light leading-[1.75] text-secondary/70">{{ $sector['body'] }}</p>
                                </div>

                                <ul class="grid gap-3 sm:grid-cols-3 lg:col-span-6 lg:grid-cols-1">
                                    @foreach ($sector['points'] as $point)
                                        <li wire:key="h2-sector-{{ $key }}-pt-{{ $loop->index }}" class="flex items-start gap-3 rounded-lg border border-border bg-neutral/40 px-4 py-3.5 text-sm font-light text-secondary/85">
                                            <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-primary" aria-hidden="true"></span>
                                            <span>{{ $point }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── 06 · Speaking & Recognition + 07 · Press Card Grid ───────────── --}}
        <section id="media" class="scroll-mt-20 bg-neutral py-20 md:py-28">
            <div class="mx-auto max-w-[1200px] px-5 md:px-8">
                <div id="awards" class="scroll-mt-24 overflow-hidden rounded-lg border border-border bg-surface lg:grid lg:grid-cols-12">
                    <div class="lg:col-span-6">
                        <img
                            src="{{ asset('images/home2-speaking.webp') }}"
                            alt="Anand Dubey speaking at an industry forum"
                            width="1248"
                            height="832"
                            loading="lazy"
                            class="block h-full min-h-[280px] w-full object-cover"
                        >
                    </div>

                    <div class="flex flex-col justify-center p-6 md:p-10 lg:col-span-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">06 · Recognition</p>
                        @foreach ($awards as $index => $award)
                            <div wire:key="h2-award-{{ $index }}" class="mt-4">
                                <span class="inline-flex rounded-full border border-border bg-neutral px-3 py-1 text-xs text-secondary">{{ $award['year'] }}</span>
                                <h2 class="mt-4 text-[28px] font-normal leading-tight text-secondary md:text-[36px]">{{ $award['title'] }}</h2>
                                <p class="mt-1.5 text-sm text-stone">{{ $award['by'] }}</p>
                                <p class="mt-4 text-base font-light leading-[1.75] text-secondary/70">{{ $award['body'] }}</p>
                                @if ($award['url'])
                                    <a href="{{ $award['url'] }}" target="_blank" rel="noopener noreferrer" class="mt-6 inline-flex h-10 items-center gap-2 rounded-[4px] border border-border px-4 text-sm font-normal text-secondary transition-colors hover:border-secondary">
                                        Read the feature <span aria-hidden="true">→</span>
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-20">
                    <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">07 · Media</p>
                            <h2 class="mt-2 text-[28px] font-normal text-secondary md:text-[38px]">In the press</h2>
                        </div>
                        <p class="text-sm font-light text-stone">Interviews and editorial features.</p>
                    </div>

                    <div class="mt-8 grid gap-4 md:grid-cols-2">
                        @foreach ($media as $index => $item)
                            <a
                                wire:key="h2-media-{{ $index }}"
                                href="{{ $item['url'] }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="group flex flex-col justify-between rounded-lg border border-border bg-surface p-6 transition-colors hover:border-secondary/40"
                            >
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">{{ $item['outlet'] }}</span>
                                        <span class="rounded-full bg-neutral px-2.5 py-0.5 text-[11px] text-stone">{{ $item['type'] }} · {{ $item['date'] }}</span>
                                    </div>
                                    <h3 class="mt-4 text-lg font-normal leading-snug text-secondary transition-colors group-hover:text-primary">
                                        {{ $item['title'] }}
                                    </h3>
                                </div>

                                <span class="mt-6 inline-flex items-center gap-1.5 text-xs font-medium text-secondary/70 transition-colors group-hover:text-primary">
                                    Read article <span aria-hidden="true">→</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── Vision & Contact CTA ───────────── --}}
        <section id="contact" class="scroll-mt-20 bg-neutral px-5 pb-20 md:px-8 md:pb-24">
            <div class="mx-auto max-w-[1200px] rounded-lg bg-secondary px-6 py-14 text-tertiary md:px-14 md:py-18">
                <p class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">The vision</p>
                <p class="font-warikoo-display mt-4 max-w-3xl text-3xl font-normal leading-tight tracking-tight md:text-[46px]">
                    “Make India a benchmark market for sustainable commercial laundry.”
                </p>
                <div class="mt-9 flex flex-col gap-6 border-t border-tertiary/15 pt-7 md:flex-row md:items-center md:justify-between">
                    <p class="max-w-lg text-sm font-light leading-relaxed text-tertiary/70">Planning a centralised laundry hub, upgrading a hotel or hospital operation, or scaling a retail laundry brand? Start the conversation.</p>
                    <button type="button" @click="$dispatch('open-contact')" class="inline-flex h-10 shrink-0 items-center gap-2 self-start rounded-[4px] bg-primary px-5 text-sm font-normal text-tertiary transition-colors hover:bg-primary-hover md:self-auto">
                        Send a message <span aria-hidden="true">→</span>
                    </button>
                </div>
            </div>
        </section>
    </main>

    {{-- ───────────── Minimal Footer ───────────── --}}
    <footer class="border-t border-border bg-surface">
        <div class="mx-auto max-w-[1200px] px-5 md:px-8">
            <div class="grid gap-10 py-14 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="#top" class="font-warikoo-display text-xl font-medium tracking-tight text-secondary">Anand Dubey<span class="text-primary">.</span></a>
                    <p class="mt-3 max-w-sm text-sm font-light leading-relaxed text-secondary/65">Country Head, India &amp; South Asia at JENSEN Group — building India’s modern laundry industry.</p>
                </div>

                <nav class="md:col-span-3" aria-label="Footer">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Explore</h3>
                    <ul class="mt-4 space-y-2">
                        @foreach ($footerLinks as $label => $href)
                            <li wire:key="h2-footer-nav-{{ $label }}"><a href="{{ $href }}" class="text-sm font-light text-secondary/70 transition-colors hover:text-primary">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="md:col-span-4">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-stone">Connect</h3>
                    <ul class="mt-4 space-y-2">
                        <li><button type="button" @click="$dispatch('open-contact')" class="text-sm font-light text-secondary/70 transition-colors hover:text-primary">Send a message</button></li>
                        @foreach ([
                            'LinkedIn' => 'https://www.linkedin.com/in/anand-dubey-829aa7148/',
                            'JENSEN Group' => 'https://www.jensen-group.com',
                            'Clean India Journal interview' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/',
                        ] as $label => $url)
                            <li wire:key="h2-footer-link-{{ $loop->index }}">
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm font-light text-secondary/70 transition-colors hover:text-primary">
                                    {{ $label }} <span aria-hidden="true">→</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-border py-6 text-xs text-stone sm:flex-row sm:items-center sm:justify-between">
                <span>© {{ now()->year }} Anand Dubey. All rights reserved.</span>
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="transition-colors hover:text-secondary">Original layout</a>
                    <a href="#top" class="inline-flex items-center gap-1 transition-colors hover:text-secondary">Back to top <span aria-hidden="true">↑</span></a>
                </div>
            </div>
        </div>
    </footer>

    {{-- ───────────── Contact Modal (Pinned Header + Thin Scrollbar) ───────────── --}}
    <div
        x-data="{ show: false }"
        x-on:open-contact.window="show = true"
        x-on:keydown.escape.window="show = false"
        x-show="show"
        x-cloak
        class="fixed inset-0 z-[60] flex items-end justify-center sm:items-center sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="home2-contact-dialog-title"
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
            class="relative flex max-h-[90svh] w-full max-w-2xl flex-col overflow-hidden rounded-t-lg border border-border bg-surface text-on-surface shadow-2xl sm:rounded-lg"
        >
            <div
                :class="atTop ? 'border-transparent' : 'border-border shadow-[0_4px_16px_-8px_rgba(28,25,23,0.08)]'"
                class="flex shrink-0 items-start justify-between gap-6 border-b bg-surface px-6 pt-6 pb-4 transition-[border-color,box-shadow] duration-200 md:px-10 md:pt-8 md:pb-5"
            >
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.12em] text-primary">Get in touch</span>
                    <h2 id="home2-contact-dialog-title" class="font-warikoo-display mt-2 text-3xl font-normal tracking-tight text-secondary md:text-4xl">Let’s talk laundry<span class="text-primary">.</span></h2>
                </div>
                <button type="button" @click="show = false" class="flex size-9 shrink-0 items-center justify-center rounded-[4px] border border-border transition-colors hover:border-secondary" aria-label="Close">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6l12 12M18 6L6 18" /></svg>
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
