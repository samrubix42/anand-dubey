<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Anand Dubey — Modernizing India’s Laundry Industry')] class extends Component
{
    public function with(): array
    {
        return [
            'navigation' => ['About' => '#about', 'Career' => '#career', 'Journey' => '#journey', 'Impact' => '#impact', 'JENSEN' => '#jensen'],

            'brands' => ['Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'Speed Queen', 'Washeteria', 'UClean', 'Franchise India', 'JENSEN Group'],

            'facts' => [
                'Current role' => 'Country Head, India & South Asia',
                'Company' => 'JENSEN Group',
                'Previously' => 'Country Manager, Alliance Laundry Systems',
                'Region' => 'India · Nepal · Bhutan · South Asia',
                'Education' => 'MBA',
                'Known for' => 'Modernizing commercial & retail laundry in India',
            ],

            'expertise' => [
                ['title' => 'Business development', 'body' => 'Opening new markets and turning first conversations into long-term commercial partnerships.'],
                ['title' => 'Channel & dealer networks', 'body' => 'Building the dealer ecosystems that let a new industry reach customers across a region.'],
                ['title' => 'Market expansion', 'body' => 'Taking commercial laundry from a handful of outlets to a nationwide retail footprint.'],
                ['title' => 'Industrial laundry systems', 'body' => 'Specifying automated, water- and energy-efficient lines for hotels, hospitals and institutions.'],
            ],

            'journey' => [
                ['when' => 'Early career', 'title' => 'MBA, then multinationals', 'body' => 'Joins Godrej & Boyce and later KOHLER, building expertise in business development, channel management and market expansion.'],
                ['when' => '2014', 'title' => 'First employee in India', 'body' => 'Joins Alliance Laundry Systems as its very first employee in India, later serving as Country Manager for India, Nepal and Bhutan.'],
                ['when' => '2015', 'title' => 'Washeteria opens', 'body' => 'Partners with ADD Laundry to launch Washeteria in Kharghar, Navi Mumbai — widely considered one of India’s earliest self-service laundromats.'],
                ['when' => '2016', 'title' => 'UClean and the franchise model', 'body' => 'Works with Arunabh Sinha and Franchise India to supply machinery and technical backing for UClean’s launch.'],
                ['when' => 'Pre-pandemic', 'title' => '~1,000 stores', 'body' => 'Organised retail laundry, powered by Speed Queen commercial machines, reaches roughly a thousand outlets.'],
                ['when' => 'Post-pandemic', 'title' => '5,000+ stores', 'body' => 'Guides a rapid scale-up as retail laundry outlets grow five-fold across the country.'],
                ['when' => 'Today', 'title' => 'JENSEN Group', 'body' => 'Leads India and South Asia for a global leader in heavy-duty, automated laundry systems.'],
            ],

            'milestones' => [
                ['year' => '2015', 'title' => 'Washeteria', 'place' => 'Kharghar, Navi Mumbai', 'body' => 'One of India’s earliest self-service laundromats, launched with ADD Laundry.'],
                ['year' => '2016', 'title' => 'UClean', 'place' => 'With Arunabh Sinha & Franchise India', 'body' => 'Commercial machinery and technical backing that helped establish organised retail laundry franchising.'],
                ['year' => '5×', 'title' => 'The scale-up', 'place' => 'Nationwide', 'body' => 'Speed Queen-equipped outlets grew from roughly 1,000 to more than 5,000 stores.'],
            ],

            'franchises' => ['UClean', 'TumbleDry', 'Fabrico', 'Waasle'],

            'sectors' => [
                'hospitality' => ['label' => 'Hospitality', 'title' => 'Five-star finish, at volume', 'body' => 'Luxury hotels need linen that is consistently immaculate. Flatwork ironers and automated wash lines deliver that finish while cutting water and energy per kilo.', 'points' => ['Flatwork ironers for sheets and table linen', 'Centralised laundry hubs serving multiple properties', 'Lower water and energy use per kilo']],
                'healthcare' => ['label' => 'Healthcare', 'title' => 'Hygiene by design', 'body' => 'Hospital laundry must keep soiled and clean linen strictly apart. Barrier washers build that separation into the machine itself.', 'points' => ['Hospital barrier washers', 'Clear soiled / clean separation', 'Reliable, repeatable wash processes']],
                'institutional' => ['label' => 'Institutional', 'title' => 'Industrial scale, automated', 'body' => 'Large institutions and central processing plants run on throughput. Tunnel washers process linen continuously with minimal manual handling.', 'points' => ['Industrial tunnel washers', 'Automated, continuous processing', 'Water- and energy-efficient operation']],
            ],
        ];
    }
};
?>

<div class="overflow-x-clip">
    {{-- ───────────── Navigation ───────────── --}}
    <header
        x-data="{ scrolled: false, open: false }"
        x-init="scrolled = window.scrollY > 24"
        @scroll.window="scrolled = window.scrollY > 24"
        :class="scrolled || open ? 'bg-surface/95 text-on-surface border-border shadow-sm backdrop-blur' : 'bg-transparent text-tertiary border-transparent'"
        class="fixed inset-x-0 top-0 z-50 border-b transition-[background-color,color,border-color] duration-300"
    >
        <nav class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-4 md:h-[72px] md:px-9">
            <a href="#top" class="font-display text-2xl uppercase tracking-wide">Anand Dubey</a>

            <ul class="hidden items-center gap-8 md:flex">
                @foreach ($navigation as $label => $href)
                    <li wire:key="nav-{{ $label }}">
                        <a href="{{ $href }}" class="group relative py-2 text-[15px]">
                            {{ $label }}
                            <span class="absolute inset-x-0 -bottom-0.5 h-px origin-left scale-x-0 bg-current transition-transform duration-300 group-hover:scale-x-100"></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            <button type="button" @click="$dispatch('open-contact')" class="hidden !h-10 !px-4 !text-sm md:inline-flex" :class="scrolled || open ? 'btn-primary' : 'btn-secondary'">Get in touch</button>

            <button type="button" class="md:hidden" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
                <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path x-show="!open" d="M3 7h18M3 12h18M3 17h18" />
                    <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </nav>

        <div x-show="open" x-cloak x-collapse class="border-t border-border bg-surface md:hidden">
            <ul class="flex flex-col px-4 py-4">
                @foreach ($navigation as $label => $href)
                    <li wire:key="mobile-nav-{{ $label }}">
                        <a href="{{ $href }}" @click="open = false" class="block py-3 font-display text-3xl uppercase">{{ $label }}</a>
                    </li>
                @endforeach
                <li class="pt-3">
                    <button type="button" @click="open = false; $dispatch('open-contact')" class="btn-primary w-full justify-center">Get in touch</button>
                </li>
            </ul>
        </div>
    </header>

    {{-- ───────────── Hero ───────────── --}}
    <section id="top" class="bg-primary text-tertiary" x-data="{ ready: false }" x-init="setTimeout(() => ready = true, 60)">
        <div class="mx-auto grid max-w-[1280px] items-end gap-10 px-4 pt-24 md:px-9 md:pt-28 lg:grid-cols-12 lg:gap-12">
            {{-- Portrait (left) --}}
            <div class="order-2 lg:order-1 lg:col-span-5">
                <img
                    src="{{ asset('images/anand-dubey.webp') }}"
                    alt="Anand Dubey speaking at an industry event"
                    width="1100"
                    height="1366"
                    fetchpriority="high"
                    class="mx-auto block h-auto max-h-[min(70svh,640px)] w-auto transition duration-700 ease-out lg:mx-0"
                    :class="ready ? 'opacity-100' : 'opacity-0'"
                >
            </div>

            {{-- Copy (right) --}}
            <div class="order-1 lg:order-2 lg:col-span-7 lg:self-center lg:pb-16">
                <p class="label-sm text-tertiary/75">Country Head · India &amp; South Asia</p>

                <h1 class="mt-5 font-display text-[clamp(2.75rem,5.6vw,5.25rem)] uppercase leading-[0.95]">
                    Building India’s<br>laundry industry.
                </h1>

                <p class="mt-6 max-w-lg text-lg leading-relaxed text-tertiary/80">
                    Anand Dubey has spent more than a decade shaping how India washes — from the country’s earliest self-service laundromats to automated tunnel washers in five-star hotels.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#about" class="btn-primary">About Anand <span aria-hidden="true">→</span></a>
                    <button type="button" @click="$dispatch('open-contact')" class="btn-secondary">Get in touch</button>
                </div>
            </div>
        </div>
    </section>

    {{-- ───────────── Brand ticker ───────────── --}}
    <div class="overflow-hidden border-b border-border bg-surface py-4" aria-label="Organisations Anand has worked with">
        <div class="flex w-max animate-marquee gap-10 whitespace-nowrap hover:[animation-play-state:paused]">
            @foreach ([...$brands, ...$brands] as $index => $brand)
                <span wire:key="brand-{{ $index }}" class="flex items-center gap-10 font-mono text-sm uppercase tracking-[0.08em] text-on-surface/60" @if ($index >= count($brands)) aria-hidden="true" @endif>
                    {{ $brand }}
                    <span class="size-1.5 rounded-full bg-primary"></span>
                </span>
            @endforeach
        </div>
    </div>

    {{-- ───────────── About + at a glance ───────────── --}}
    <section id="about" class="mx-auto max-w-[1280px] scroll-mt-20 px-4 py-20 md:px-9 md:py-28">
        <span class="label-sm text-primary">01 — About</span>
        <div class="mt-6 grid gap-12 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-7">
                <h2 x-data="{ v: false }" x-intersect.once="v = true" :class="v && 'is-visible'" class="reveal font-serif text-4xl leading-[1.15] md:text-5xl">
                    A business leader who helped turn laundry into one of India’s most organised service industries.
                </h2>
                <div x-data="{ v: false }" x-intersect.once="v = true" :class="v && 'is-visible'" class="reveal mt-8 space-y-5 text-lg leading-relaxed text-on-surface/75">
                    <p>Anand Dubey is a prominent Indian business executive widely recognised for modernizing the country’s commercial and retail laundry industry. He currently serves as Country Head for India and South Asia at JENSEN Group, a global leader in heavy-duty, automated laundry systems.</p>
                    <p>His path runs from multinational corporations — Godrej &amp; Boyce and KOHLER — through more than a decade building Alliance Laundry Systems’ presence in India, Nepal and Bhutan, creating the dealer networks and ecosystems a new industry needed to grow.</p>
                </div>
            </div>

            <aside x-data="{ v: false }" x-intersect.once="v = true" :class="v && 'is-visible'" class="reveal lg:col-span-5" style="transition-delay: 150ms">
                <div class="card p-6 md:p-8">
                    <h3 class="label-sm text-on-surface/50">At a glance</h3>
                    <dl class="mt-4 divide-y divide-border">
                        @foreach ($facts as $label => $value)
                            <div wire:key="fact-{{ $loop->index }}" class="grid grid-cols-[110px_1fr] gap-4 py-3.5">
                                <dt class="text-sm text-on-surface/50">{{ $label }}</dt>
                                <dd class="text-[15px] font-medium">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </aside>
        </div>
    </section>

    {{-- ───────────── Stats ───────────── --}}
    <section class="border-y border-border bg-surface">
        <dl class="mx-auto grid max-w-[1280px] grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['value' => 5000, 'suffix' => '+', 'label' => 'Retail laundry stores nationwide'],
                ['value' => 10, 'suffix' => '+', 'label' => 'Years building the industry'],
                ['value' => 3, 'suffix' => '', 'label' => 'Countries in first regional remit'],
                ['value' => 2015, 'suffix' => '', 'label' => 'Early self-service laundromat', 'plain' => true],
            ] as $index => $stat)
                <div
                    wire:key="stat-{{ $index }}"
                    x-data="{
                        current: {{ ($stat['plain'] ?? false) ? $stat['value'] : 0 }},
                        target: {{ $stat['value'] }},
                        animate() {
                            if (this.current === this.target || window.matchMedia('(prefers-reduced-motion: reduce)').matches) { this.current = this.target; return; }
                            const start = performance.now();
                            const tick = (now) => {
                                const p = Math.min((now - start) / 1600, 1);
                                this.current = Math.round(this.target * (1 - Math.pow(1 - p, 3)));
                                if (p < 1) requestAnimationFrame(tick);
                            };
                            requestAnimationFrame(tick);
                        }
                    }"
                    x-intersect.once="animate()"
                    @class([
                        'flex flex-col-reverse gap-2 border-border px-4 py-10 md:px-9 md:py-12',
                        'border-r' => $index % 2 === 0,
                        'lg:border-r' => $index < 3,
                        'border-t lg:border-t-0' => $index >= 2,
                    ])
                >
                    <dt class="label-sm text-on-surface/55">{{ $stat['label'] }}</dt>
                    <dd class="font-display text-5xl leading-none text-primary md:text-6xl">
                        <span x-text="{{ ($stat['plain'] ?? false) ? 'current' : 'current.toLocaleString(\'en-IN\')' }}">{{ ($stat['plain'] ?? false) ? $stat['value'] : number_format($stat['value']) }}</span>{{ $stat['suffix'] }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- ───────────── Expertise ───────────── --}}
    <section class="mx-auto max-w-[1280px] px-4 py-20 md:px-9 md:py-28">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <span class="label-sm text-primary">02 — Expertise</span>
                <h2 class="mt-4 font-display text-5xl uppercase leading-none md:text-6xl">What he brings</h2>
            </div>
            <p class="max-w-sm text-on-surface/65">Skills built at multinationals and sharpened over a decade in commercial laundry.</p>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($expertise as $index => $item)
                <article
                    wire:key="expertise-{{ $index }}"
                    x-data="{ v: false }"
                    x-intersect.once="v = true"
                    :class="v && 'is-visible'"
                    class="reveal card group flex flex-col p-6 transition-colors hover:border-primary"
                    style="transition-delay: {{ $index * 90 }}ms"
                >
                    <span class="flex size-10 items-center justify-center rounded-full bg-neutral font-mono text-sm text-primary transition-colors group-hover:bg-primary group-hover:text-tertiary">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <h3 class="mt-8 text-xl font-semibold">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-[15px] leading-relaxed text-on-surface/65">{{ $item['body'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ───────────── Career (Livewire) ───────────── --}}
    <section id="career" class="scroll-mt-20 border-t border-border bg-surface">
        <div class="mx-auto max-w-[1280px] px-4 py-20 md:px-9 md:py-28">
            <div class="mb-12 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div>
                    <span class="label-sm text-primary">03 — Career</span>
                    <h2 class="mt-4 font-display text-5xl uppercase leading-none md:text-6xl">Three chapters</h2>
                </div>
                <p class="max-w-sm text-on-surface/65">Select a chapter to explore each role.</p>
            </div>

            <livewire:career-timeline />
        </div>
    </section>

    {{-- ───────────── Journey timeline ───────────── --}}
    <section id="journey" class="mx-auto max-w-[1280px] scroll-mt-20 px-4 py-20 md:px-9 md:py-28">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-28">
                    <span class="label-sm text-primary">04 — Journey</span>
                    <h2 class="mt-4 font-serif text-4xl leading-[1.15] md:text-5xl">From one laundromat to a national industry.</h2>
                    <p class="mt-6 text-on-surface/65">The milestones that shaped India’s organised laundry sector — and Anand’s part in each.</p>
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
                <span aria-hidden="true" class="absolute bottom-2 left-[7px] top-2 w-px bg-muted"></span>
                <span aria-hidden="true" class="absolute left-[7px] top-2 w-px origin-top bg-primary" :style="`height: calc((100% - 1rem) * ${progress})`"></span>

                @foreach ($journey as $index => $step)
                    <li
                        wire:key="journey-{{ $index }}"
                        x-data="{ v: false }"
                        x-intersect.once.margin.-15%="v = true"
                        :class="v && 'is-visible'"
                        class="reveal relative pb-10 pl-10 last:pb-0"
                    >
                        <span aria-hidden="true" class="absolute left-0 top-1.5 size-[15px] rounded-full border-2 border-primary bg-neutral transition-colors duration-500" :class="v && '!bg-primary'"></span>
                        <span class="label-sm text-primary">{{ $step['when'] }}</span>
                        <h3 class="mt-2 text-2xl font-semibold">{{ $step['title'] }}</h3>
                        <p class="mt-2 max-w-xl leading-relaxed text-on-surface/70">{{ $step['body'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ───────────── Impact ───────────── --}}
    <section id="impact" class="scroll-mt-20 bg-secondary text-tertiary">
        <div class="mx-auto max-w-[1280px] px-4 py-20 md:px-9 md:py-28">
            <span class="label-sm text-tertiary/55">05 — Impact</span>
            <h2 class="mt-4 max-w-3xl font-serif text-4xl leading-[1.15] md:text-5xl">Laying the foundations of organised retail laundry.</h2>

            <ol class="mt-14 grid gap-px overflow-hidden rounded-lg bg-tertiary/15 md:grid-cols-3">
                @foreach ($milestones as $index => $milestone)
                    <li
                        wire:key="milestone-{{ $index }}"
                        x-data="{ v: false }"
                        x-intersect.once="v = true"
                        :class="v && 'is-visible'"
                        class="reveal group flex flex-col bg-secondary p-6 transition-colors duration-300 hover:bg-primary md:p-8"
                        style="transition-delay: {{ $index * 120 }}ms"
                    >
                        <span class="font-display text-6xl leading-none text-tertiary/25 transition-colors group-hover:text-tertiary/50">{{ $milestone['year'] }}</span>
                        <h3 class="mt-8 text-2xl font-semibold">{{ $milestone['title'] }}</h3>
                        <p class="label-sm mt-2 text-tertiary/55">{{ $milestone['place'] }}</p>
                        <p class="mt-5 leading-relaxed text-tertiary/75">{{ $milestone['body'] }}</p>
                    </li>
                @endforeach
            </ol>

            <div class="mt-14 grid gap-12 lg:grid-cols-2">
                {{-- Growth bars --}}
                <div x-data="{ v: false }" x-intersect.once="v = true">
                    <span class="label-sm text-tertiary/55">Speed Queen-equipped retail stores</span>
                    <div class="mt-5 space-y-3">
                        @foreach ([['Pre-pandemic', '~1,000', 20, 'bg-tertiary/35', 0], ['Today', '5,000+', 100, 'bg-primary', 300]] as [$label, $value, $width, $color, $delay])
                            <div wire:key="bar-{{ $loop->index }}" class="flex items-center gap-4">
                                <span class="w-24 shrink-0 font-mono text-xs text-tertiary/65">{{ $label }}</span>
                                <div class="h-9 flex-1 rounded-sm bg-tertiary/10">
                                    <div class="flex h-full items-center justify-end rounded-sm pr-3 font-mono text-xs transition-[width] duration-[1500ms] ease-out {{ $color }}" style="transition-delay: {{ $delay }}ms" :style="{ width: (v ? {{ $width }} : 0) + '%' }">{{ $value }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Franchise ecosystem --}}
                <div>
                    <span class="label-sm text-tertiary/55">The franchise model he helped enable</span>
                    <p class="mt-5 leading-relaxed text-tertiary/75">UClean’s launch helped prove organised retail laundry could work as a franchise — paving the way for a wave of national chains.</p>
                    <ul class="mt-5 flex flex-wrap gap-2">
                        @foreach ($franchises as $franchise)
                            <li wire:key="franchise-{{ $loop->index }}" class="rounded-full border border-tertiary/25 px-4 py-2 font-mono text-xs uppercase tracking-[0.08em]">{{ $franchise }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ───────────── JENSEN focus with sector tabs ───────────── --}}
    <section id="jensen" class="mx-auto max-w-[1280px] scroll-mt-20 px-4 py-20 md:px-9 md:py-28" x-data="{ sector: 'hospitality' }">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="label-sm text-primary">06 — Current focus</span>
                <h2 class="mt-4 font-display text-5xl uppercase leading-none md:text-6xl">JENSEN Group</h2>
                <p class="mt-6 text-lg leading-relaxed text-on-surface/75">Large-scale, sustainable and automated industrial laundry operations — deploying water- and energy-efficient machinery for luxury hotels, hospitals and centralised laundry hubs.</p>

                <div class="mt-8 flex flex-wrap gap-2" role="tablist" aria-label="Sectors">
                    @foreach ($sectors as $key => $sector)
                        <button
                            type="button"
                            role="tab"
                            wire:key="sector-tab-{{ $key }}"
                            @click="sector = '{{ $key }}'"
                            :aria-selected="sector === '{{ $key }}'"
                            :class="sector === '{{ $key }}' ? 'bg-secondary text-tertiary' : 'bg-surface text-on-surface hover:border-secondary'"
                            class="rounded-full border border-border px-4 py-2 font-mono text-xs uppercase tracking-[0.08em] transition-colors"
                        >{{ $sector['label'] }}</button>
                    @endforeach
                </div>
            </div>

            <div class="relative lg:col-span-7">
                @foreach ($sectors as $key => $sector)
                    <article
                        wire:key="sector-panel-{{ $key }}"
                        x-show="sector === '{{ $key }}'"
                        x-transition:enter="transition duration-500 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-3"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        @if (! $loop->first) x-cloak @endif
                        class="card p-6 md:p-10"
                        role="tabpanel"
                    >
                        <span class="chip bg-primary text-tertiary">{{ $sector['label'] }}</span>
                        <h3 class="mt-6 font-serif text-3xl leading-tight md:text-4xl">{{ $sector['title'] }}</h3>
                        <p class="mt-4 text-lg leading-relaxed text-on-surface/70">{{ $sector['body'] }}</p>
                        <ul class="mt-8 divide-y divide-border border-y border-border">
                            @foreach ($sector['points'] as $point)
                                <li wire:key="sector-{{ $key }}-point-{{ $loop->index }}" class="flex items-baseline gap-4 py-3.5">
                                    <span class="font-mono text-sm text-primary">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Sustainability band --}}
        <div x-data="{ v: false }" x-intersect.once="v = true" :class="v && 'is-visible'" class="reveal mt-16 grid gap-6 rounded-lg bg-primary p-6 text-tertiary md:grid-cols-[auto_1fr] md:items-center md:gap-10 md:p-10">
            <svg aria-hidden="true" class="size-12 shrink-0" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M24 5c7 9 13 16 13 24a13 13 0 0 1-26 0c0-8 6-15 13-24Z" />
                <path d="M18 31a6 6 0 0 0 6 6" />
            </svg>
            <div>
                <h3 class="text-2xl font-semibold">Efficiency built in.</h3>
                <p class="mt-2 max-w-3xl text-tertiary/80">His work at JENSEN centres on water- and energy-efficient machinery — so scaling laundry capacity doesn’t have to mean scaling its footprint.</p>
            </div>
        </div>
    </section>

    {{-- ───────────── Contact call-to-action ───────────── --}}
    <section id="contact" class="scroll-mt-20 bg-primary text-tertiary">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-8 px-4 py-16 md:flex-row md:items-end md:justify-between md:px-9 md:py-20">
            <div>
                <span class="label-sm text-tertiary/70">07 — Contact</span>
                <h2 class="mt-4 font-display text-5xl uppercase leading-none md:text-6xl">Let’s talk laundry.</h2>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-tertiary/80">Planning a centralised laundry hub, upgrading a hotel or hospital operation, or building a retail laundry brand? Start the conversation here.</p>
            </div>
            <button type="button" @click="$dispatch('open-contact')" class="btn-primary shrink-0 self-start md:self-auto">Send a message <span aria-hidden="true">→</span></button>
        </div>
    </section>

    {{-- ───────────── Footer ───────────── --}}
    <footer class="bg-secondary text-tertiary">
        <div class="mx-auto max-w-[1280px] px-4 md:px-9">
            <div class="grid gap-10 py-14 md:grid-cols-12 md:py-16">
                <div class="md:col-span-5">
                    <a href="#top" class="font-display text-3xl uppercase">Anand Dubey</a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-tertiary/60">Country Head, India &amp; South Asia at JENSEN Group — building India’s modern laundry industry.</p>
                </div>

                <nav class="md:col-span-3" aria-label="Footer">
                    <h3 class="label-sm text-tertiary/45">Explore</h3>
                    <ul class="mt-4 space-y-2.5">
                        @foreach ([...['Home' => '#top'], ...$navigation] as $label => $href)
                            <li wire:key="footer-nav-{{ $label }}"><a href="{{ $href }}" class="text-sm text-tertiary/75 transition-colors hover:text-tertiary">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>

                <div class="md:col-span-4">
                    <h3 class="label-sm text-tertiary/45">Connect</h3>
                    <ul class="mt-4 space-y-2.5">
                        <li><button type="button" @click="$dispatch('open-contact')" class="text-sm text-tertiary/75 transition-colors hover:text-tertiary">Send a message</button></li>
                        <li>
                            <a href="https://www.jensen-group.com" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-sm text-tertiary/75 transition-colors hover:text-tertiary">
                                JENSEN Group
                                <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-tertiary/10 py-6 text-sm text-tertiary/50 sm:flex-row sm:items-center sm:justify-between">
                <span>© {{ now()->year }} Anand Dubey. All rights reserved.</span>
                <a href="#top" class="inline-flex items-center gap-1.5 transition-colors hover:text-tertiary">Back to top <span aria-hidden="true">↑</span></a>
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
        class="fixed inset-0 z-[60] flex items-end justify-center p-0 sm:items-center sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="contact-dialog-title"
    >
        <div
            x-show="show"
            x-transition.opacity.duration.300ms
            @click="show = false"
            class="absolute inset-0 bg-secondary/70 backdrop-blur-sm"
        ></div>

        <div
            x-show="show"
            x-trap.noscroll="show"
            x-transition:enter="transition duration-300 ease-out"
            x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition duration-200 ease-in"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-6 sm:scale-95"
            class="relative max-h-[92svh] w-full max-w-2xl overflow-y-auto rounded-t-2xl bg-surface text-on-surface sm:rounded-lg"
        >
            <div class="flex items-start justify-between gap-6 px-6 pt-6 md:px-10 md:pt-10">
                <div>
                    <span class="label-sm text-primary">Get in touch</span>
                    <h2 id="contact-dialog-title" class="mt-2 font-display text-4xl uppercase leading-none md:text-5xl">Let’s talk laundry.</h2>
                </div>
                <button type="button" @click="show = false" class="flex size-10 shrink-0 items-center justify-center rounded-full border border-border transition-colors hover:bg-neutral" aria-label="Close">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6l12 12M18 6L6 18" /></svg>
                </button>
            </div>

            <livewire:contact-form />
        </div>
    </div>
</div>
