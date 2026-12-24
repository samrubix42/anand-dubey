{{--
    Home page header in the ankurwarikoo.com style: a slim near-black bar,
    name on the left, links on the right. Sticky, with scroll-spy on the home sections.
--}}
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
        open: false,
        active: '',
        sections: @js($spySections),
        update() {
            this.active = '';
            for (const id of this.sections) {
                const el = document.getElementById(id);
                if (el && el.getBoundingClientRect().top <= 120) this.active = id;
            }
        }
    }"
    x-init="update()"
    @scroll.window.throttle.80ms="update()"
    class="sticky top-0 z-50 bg-[#111111] text-tertiary"
>
    <nav class="mx-auto flex h-[70px] max-w-[1200px] items-center justify-between gap-8 px-5 md:px-10" aria-label="Main">
        <a href="{{ $homeUrl }}" class="font-hero text-[22px] font-medium tracking-[-0.02em] text-tertiary">anand dubey<span class="text-primary">.</span></a>

        <ul class="hidden items-center gap-8 lg:flex">
            @foreach ($navItems as $item)
                <li wire:key="nav-{{ $item['label'] }}">
                    <a
                        href="{{ $item['href'] }}"
                        :class="{ '!text-primary': {{ $item['active'] }} }"
                        class="text-[15px] font-medium text-tertiary transition-colors hover:text-primary"
                    >{{ $item['label'] }}</a>
                </li>
            @endforeach
            <li>
                <a href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif @class(['text-[15px] font-medium transition-colors hover:text-primary', 'text-primary' => request()->routeIs('contact'), 'text-tertiary' => ! request()->routeIs('contact')])>Contact</a>
            </li>
        </ul>

        <button type="button" class="flex size-10 items-center justify-center lg:hidden" @click="open = !open" :aria-expanded="open" aria-label="Toggle menu">
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                <path x-show="!open" d="M4 8h16M4 16h16" />
                <path x-show="open" x-cloak d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </nav>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-collapse class="border-t border-tertiary/10 lg:hidden">
        <ul class="flex flex-col px-5 py-3">
            @foreach ($navigation as $label => $href)
                <li wire:key="mobile-nav-{{ $label }}" class="border-b border-tertiary/10">
                    <a href="{{ $href }}" @click="open = false" class="block py-4 text-[15px] font-medium">{{ $label }}</a>
                </li>
            @endforeach
            <li>
                <a href="{{ route('contact') }}" class="block w-full py-4 text-left text-[15px] font-medium">Contact</a>
            </li>
        </ul>
    </div>
</header>
