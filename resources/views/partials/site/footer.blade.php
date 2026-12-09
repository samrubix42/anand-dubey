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
