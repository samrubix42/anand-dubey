{{-- ───────────── Navigation (with scroll-spy on the current page's sections) ───────────── --}}
@php
    $navItems = collect($navigation)->map(function (string $href, string $label) use ($pageUrl): array {
        [$path, $section] = array_pad(explode('#', $href, 2), 2, '');

        return ['label' => $label, 'href' => $href, 'active' => $path === $pageUrl ? "active === '{$section}'" : 'false'];
    })->values();
    $spySections = collect($navigation)
        ->filter(fn (string $href): bool => str_starts_with($href, $pageUrl.'#'))
        ->map(fn (string $href): string => explode('#', $href, 2)[1])
        ->values();
@endphp
{{-- $overDarkHero: when true the bar starts transparent with light text over a dark hero, then turns white on scroll. --}}
@php($overDarkHero = $overDarkHero ?? false)
<header
    x-data="{
        scrolled: false,
        open: false,
        active: '',
        sections: @js($spySections),
        update() {
            this.scrolled = window.scrollY > 24;
            this.active = '';
            for (const id of this.sections) {
                const el = document.getElementById(id);
                if (el && el.getBoundingClientRect().top <= 140) this.active = id;
            }
        },
        get light() { return {{ $overDarkHero ? 'true' : 'false' }} && ! this.scrolled && ! this.open }
    }"
    x-init="update()"
    @scroll.window.throttle.80ms="update()"
    :class="light ? 'border-transparent bg-transparent text-tertiary' : 'border-border bg-surface/95 text-secondary backdrop-blur-md'"
    class="fixed inset-x-0 top-0 z-50 border-b transition-colors duration-300"
>
    <nav class="mx-auto flex h-[72px] max-w-[1200px] items-center justify-between gap-6 px-5 md:h-20 md:px-10">
        <a href="{{ $homeUrl }}" class="text-[15px] font-normal uppercase tracking-[0.28em]">Anand Dubey<span class="text-primary">.</span></a>

        <ul class="hidden items-center lg:flex">
            @foreach ($navItems as $item)
                <li wire:key="nav-{{ $item['label'] }}" class="flex items-center">
                    @unless ($loop->first)
                        <span aria-hidden="true" class="h-3 w-px bg-current opacity-20"></span>
                    @endunless
                    <a
                        href="{{ $item['href'] }}"
                        :class="{{ $item['active'] }} ? 'text-primary' : 'opacity-75 hover:opacity-100'"
                        class="px-5 text-[12px] uppercase tracking-[0.16em] transition"
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>

        <button type="button" @click="$dispatch('open-contact')" class="btn-primary !hidden !h-10 !px-6 !text-[12px] lg:!inline-flex">Work with me</button>

        <button type="button" class="flex size-10 items-center justify-center rounded-full border border-current/25 lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                <path x-show="!open" d="M4 8h16M4 16h16" />
                <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </nav>

    <div x-show="open" x-cloak x-collapse class="border-t border-border bg-surface lg:hidden">
        <ul class="flex flex-col px-5 py-6">
            @foreach ($navigation as $label => $href)
                <li wire:key="mobile-nav-{{ $label }}" class="border-b border-border last:border-b-0">
                    <a href="{{ $href }}" @click="open = false" class="flex items-center justify-between py-4 text-sm uppercase tracking-[0.18em]">
                        {{ $label }} <span class="text-primary" aria-hidden="true">→</span>
                    </a>
                </li>
            @endforeach
            <li class="pt-6">
                <button type="button" @click="open = false; $dispatch('open-contact')" class="btn-primary w-full justify-center">Work with me</button>
            </li>
        </ul>
    </div>
</header>
