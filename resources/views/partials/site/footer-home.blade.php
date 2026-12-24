{{--
    Home page footer following robinsharma.com-DESIGN.md: near-black ink (#040404), flat (no shadows),
    centred and spacious, thin neutral rules, wide-tracked uppercase labels.
    Expects: $footerLinks
--}}
<footer class="bg-[#040404] text-tertiary">
    <div class="mx-auto max-w-[1200px] px-5 md:px-[50px]">
        {{-- Brand --}}
        <div class="flex flex-col items-center py-20 text-center md:py-[100px]">
            <a href="#top" class="text-[22px] font-normal uppercase tracking-[5.5px] text-tertiary md:text-[28px]">Anand Dubey</a>
            <p class="mt-5 max-w-md text-sm font-light leading-relaxed text-[#a7a7a7]">Traditional Industries. Extraordinary Possibilities. Industry leader, laundry expert, speaker and mentor.</p>
        </div>

        {{-- Navigation --}}
        <nav aria-label="Footer" class="border-t border-tertiary/10 py-8">
            <ul class="flex flex-wrap items-center justify-center gap-y-3">
                @foreach ($footerLinks as $label => $href)
                    <li wire:key="footer-nav-{{ $label }}" class="flex items-center">
                        <a href="{{ $href }}" class="px-5 text-sm font-normal uppercase tracking-[0.08em] text-tertiary/85 transition-colors hover:text-primary md:px-7">{{ $label }}</a>
                        @unless ($loop->last)
                            <span aria-hidden="true" class="h-4 w-px bg-tertiary/15"></span>
                        @endunless
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Bottom line --}}
        <div class="flex flex-col items-center gap-4 border-t border-tertiary/10 py-8 text-xs uppercase tracking-[0.1em] text-tertiary/40 sm:flex-row sm:justify-between">
            <span>© {{ now()->year }} Anand Dubey</span>
            <a href="{{ \App\Support\Profile::LINKEDIN }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-tertiary">LinkedIn ↗</a>
            <a href="#top" class="transition-colors hover:text-tertiary">Back to top ↑</a>
        </div>
    </div>
</footer>
