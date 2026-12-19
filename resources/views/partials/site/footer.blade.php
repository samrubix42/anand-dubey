{{-- ───────────── Footer ───────────── --}}
<footer class="bg-secondary text-tertiary">
    <div class="mx-auto max-w-[1200px] px-5 md:px-10">
        <div class="grid gap-14 border-t border-tertiary/10 py-20 md:grid-cols-12 md:gap-8">
            <div class="md:col-span-5">
                <a href="#top" class="text-[15px] uppercase tracking-[0.28em]">Anand Dubey<span class="text-primary">.</span></a>
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-tertiary/55">Laundry industry expert. Two decades building India’s commercial, retail and industrial laundry sector.</p>
            </div>

            <nav class="md:col-span-4" aria-label="Footer">
                <h3 class="label-sm text-tertiary/40">Explore</h3>
                <ul class="mt-6 grid grid-cols-2 gap-x-6 gap-y-3">
                    @foreach ($footerLinks as $label => $href)
                        <li wire:key="footer-nav-{{ $label }}"><a href="{{ $href }}" class="text-sm text-tertiary/55 transition-colors hover:text-primary">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <div class="md:col-span-3">
                <h3 class="label-sm text-tertiary/40">Connect</h3>
                <ul class="mt-6 space-y-3">
                    <li><button type="button" @click="$dispatch('open-contact')" class="text-sm text-tertiary/55 transition-colors hover:text-primary">Send a message</button></li>
                    @foreach ([
                        'LinkedIn' => 'https://www.linkedin.com/in/anand-dubey-829aa7148/',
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
