<div class="overflow-x-clip">
    @include('partials.site.header')

    <main>
        {{-- ───────────── Page intro ───────────── --}}
        <section id="top" class="border-b border-border">
            <div class="mx-auto grid max-w-[1200px] items-end gap-10 px-5 pt-28 pb-14 md:px-8 md:pt-36 md:pb-20 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-8">
                    <nav aria-label="Breadcrumb" class="text-sm text-stone">
                        <a href="{{ route('home') }}" class="transition-colors hover:text-secondary">Home</a>
                        <span aria-hidden="true" class="mx-2">/</span>
                        <span class="text-secondary">About</span>
                    </nav>
                    <h1 class="mt-5 font-display text-[clamp(2.75rem,6vw,5.5rem)] uppercase leading-[0.95] text-secondary">About Anand Dubey<span class="text-primary">.</span></h1>
                    <p class="mt-6 max-w-2xl text-body-lg text-secondary/70">Country Head for India &amp; South Asia at JENSEN Group, with two decades spent building India’s commercial and industrial laundry industry.</p>
                </div>
                <div class="flex flex-wrap gap-3 lg:col-span-4 lg:justify-end">
                    <a href="#contact" class="btn-primary">Contact <span aria-hidden="true">→</span></a>
                    <a href="{{ route('home') }}#story" class="btn-outline">Read his story</a>
                </div>
            </div>
        </section>

        {{-- ───────────── About ───────────── --}}
        @include('partials.about', ['label' => '01 · About'])

        {{-- ───────────── Career (Livewire) ───────────── --}}
        <section id="career" class="scroll-mt-20 border-t border-border">
            <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
                <div class="mb-12 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div class="max-w-2xl">
                        <p class="label-sm text-primary">02 · Career</p>
                        <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Three chapters</h2>
                    </div>
                    <p class="max-w-xs text-sm text-secondary/60">Tap a chapter to see the role, what it involved and what came of it.</p>
                </div>

                <livewire:career-timeline />
            </div>
        </section>

        {{-- ───────────── Contact (inline form) ───────────── --}}
        <section id="contact" class="scroll-mt-20 border-t border-border bg-surface">
            <div class="mx-auto grid max-w-[1200px] gap-12 px-5 py-20 md:px-8 md:py-28 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <p class="label-sm text-primary">03 · Contact</p>
                    <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">Get in touch</h2>
                    <p class="mt-5 max-w-md leading-relaxed text-secondary/65">Planning a centralised laundry hub, upgrading a hotel or hospital operation, or building a retail laundry brand? Send a message and Anand’s team will get back to you.</p>

                    <ul class="mt-10 divide-y divide-border border-y border-border">
                        @foreach ($contactLinks as $label => $url)
                            <li wire:key="contact-link-{{ $loop->index }}">
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between py-4 font-medium transition-colors hover:text-primary">
                                    {{ $label }}
                                    <svg class="size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="rounded-2xl border border-border bg-neutral lg:col-span-7">
                    <livewire:contact-form />
                </div>
            </div>
        </section>
    </main>

    @include('partials.site.footer')

    @include('partials.site.contact-modal')
</div>
