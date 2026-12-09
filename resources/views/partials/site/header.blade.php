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
<header
    x-data="{
        scrolled: false,
        open: false,
        active: '',
        sections: @js($spySections),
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
        <a href="{{ $homeUrl }}" class="text-lg font-semibold tracking-tight">Anand Dubey<span class="text-primary">.</span></a>

        <ul class="hidden items-center gap-1 md:flex">
            @foreach ($navItems as $item)
                <li wire:key="nav-{{ $item['label'] }}">
                    <a
                        href="{{ $item['href'] }}"
                        :class="{{ $item['active'] }} ? 'bg-secondary/[0.06] text-secondary' : 'text-secondary/60 hover:text-secondary'"
                        class="rounded-full px-4 py-2 text-[15px] transition-colors"
                    >{{ $item['label'] }}</a>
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
