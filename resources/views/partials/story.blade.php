{{--
    Story section from the CEO India Magazine cover story.
    Expects: $story (App\Support\Profile::story()), $label (e.g. "02 · Story").
--}}
<section id="story" class="scroll-mt-20 border-t border-border">
    <div class="mx-auto max-w-[1200px] px-5 py-20 md:px-8 md:py-28">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-16">
            {{-- Cover --}}
            <div class="lg:col-span-5">
                <a href="{{ asset(\App\Support\Profile::MAGAZINE_PDF) }}" target="_blank" rel="noopener noreferrer" class="group block">
                    <img
                        src="{{ asset('images/gallery/ceo-india-magazine-cover.webp') }}"
                        alt="Anand Dubey on the cover of CEO India Magazine, Vol 8 Issue 25"
                        width="1200"
                        height="1697"
                        loading="lazy"
                        class="w-full rounded-xl border border-border shadow-[0_20px_50px_-20px_rgba(28,25,23,0.35)] transition-transform duration-500 group-hover:-translate-y-1"
                    >
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-medium transition-colors group-hover:text-primary">
                        Read the cover story (PDF)
                        <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                    </span>
                </a>
            </div>

            {{-- Roots --}}
            <div class="lg:col-span-7">
                <p class="label-sm text-primary">{{ $label }}</p>
                <h2 class="mt-4 font-display text-[44px] uppercase leading-none md:text-6xl">From Purebadal to JENSEN</h2>
                <p class="mt-5 max-w-xl text-lg leading-relaxed text-secondary/65">{{ $story['intro'] }}</p>

                <ol class="mt-10 divide-y divide-border border-y border-border">
                    @foreach ($story['roots'] as $step)
                        <li wire:key="story-root-{{ $loop->index }}" class="grid gap-1 py-5 sm:grid-cols-[96px_1fr] sm:gap-6">
                            <span class="text-sm font-medium text-primary">{{ $step['when'] }}</span>
                            <div>
                                <h3 class="font-semibold tracking-tight">{{ $step['title'] }}</h3>
                                <p class="mt-1 leading-relaxed text-secondary/60">{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <blockquote class="mt-10 text-2xl font-medium leading-snug tracking-tight md:text-3xl">
                    “{{ $story['quotes'][0] }}”
                </blockquote>
            </div>
        </div>

        {{-- Values --}}
        <div class="mt-20">
            <h3 class="label-sm text-stone">Three principles from his childhood</h3>
            <div class="mt-5 grid gap-4 md:grid-cols-3">
                @foreach ($story['values'] as $value)
                    <article wire:key="story-value-{{ $loop->index }}" class="rounded-xl border border-border bg-surface p-6 md:p-7">
                        <span class="text-sm font-medium text-stone">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h4 class="mt-3 text-2xl font-semibold tracking-tight text-primary">{{ $value['word'] }}</h4>
                        <p class="mt-2 leading-relaxed text-secondary/65">{{ $value['meaning'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Philosophy --}}
        <div class="mt-16 grid gap-10 border-t border-border pt-12 md:grid-cols-3">
            <figure>
                <p class="label-sm text-stone">On leadership</p>
                <blockquote class="mt-3 text-xl font-medium leading-snug tracking-tight">“{{ $story['quotes'][1] }}”</blockquote>
            </figure>
            <figure>
                <p class="label-sm text-stone">To young professionals</p>
                <blockquote class="mt-3 text-xl font-medium leading-snug tracking-tight">“{{ $story['quotes'][2] }}”</blockquote>
            </figure>
            <figure>
                <p class="label-sm text-stone">The next decade</p>
                <p class="mt-3 leading-relaxed text-secondary/65">{{ $story['vision'] }}</p>
            </figure>
        </div>
    </div>
</section>
