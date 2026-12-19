{{--
    Story section from the CEO India Magazine cover story.
    Expects: $story (App\Support\Profile::story()), $label (e.g. "02 · Story").
--}}
<section id="story" class="scroll-mt-20 bg-mist">
    <div class="section">
        <div class="grid gap-16 lg:grid-cols-12 lg:gap-20">
            {{-- Cover --}}
            <div class="lg:col-span-5">
                <a href="{{ asset(\App\Support\Profile::MAGAZINE_PDF) }}" target="_blank" rel="noopener noreferrer" class="group block">
                    <img
                        src="{{ asset('images/gallery/ceo-india-magazine-cover.webp') }}"
                        alt="Anand Dubey on the cover of CEO India Magazine, Vol 8 Issue 25"
                        width="1200"
                        height="1697"
                        loading="lazy"
                        class="w-full rounded-md border border-border transition-transform duration-500 group-hover:-translate-y-1"
                    >
                    <span class="mt-6 inline-flex items-center gap-2 text-xs uppercase tracking-[0.16em] transition-colors group-hover:text-primary">
                        Read the cover story (PDF)
                        <svg class="size-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M6 3h7v7M13 3 4 12" /></svg>
                    </span>
                </a>
            </div>

            {{-- Roots --}}
            <div class="lg:col-span-7">
                <p class="eyebrow">{{ $label }}</p>
                <h2 class="heading-lg mt-8">From a village in Bhadohi to India’s laundry industry.</h2>
                <p class="mt-8 max-w-xl text-body-lg text-on-surface/80">{{ $story['intro'] }}</p>

                <ol class="mt-12 divide-y divide-secondary/15 border-y border-secondary/15">
                    @foreach ($story['roots'] as $step)
                        <li wire:key="story-root-{{ $loop->index }}" class="grid gap-2 py-7 sm:grid-cols-[110px_1fr] sm:gap-8">
                            <span class="text-sm uppercase tracking-[0.14em] text-primary">{{ $step['when'] }}</span>
                            <div>
                                <h3 class="text-lg">{{ $step['title'] }}</h3>
                                <p class="mt-2 leading-relaxed text-on-surface/80">{{ $step['body'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <blockquote class="mt-12 text-2xl font-light leading-snug tracking-[-0.01em] text-secondary md:text-[28px]">
                    “{{ $story['advice'] }}”
                </blockquote>
            </div>
        </div>

        {{-- Values --}}
        <div class="mt-24 lg:mt-32">
            <h3 class="label-sm text-stone">Three principles from his childhood</h3>
            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($story['values'] as $value)
                    <article wire:key="story-value-{{ $loop->index }}" class="rounded-md bg-surface p-8 md:p-10">
                        <span class="text-sm tracking-[0.14em] text-stone">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h4 class="mt-5 text-[26px] font-normal tracking-[-0.01em] text-primary">{{ $value['word'] }}</h4>
                        <p class="mt-3 leading-relaxed text-on-surface/80">{{ $value['meaning'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        {{-- Philosophy --}}
        <div class="mt-20 grid gap-12 border-t border-secondary/15 pt-16 md:grid-cols-3 lg:gap-16">
            <figure>
                <p class="label-sm text-stone">On leadership</p>
                <blockquote class="mt-4 text-xl font-light leading-snug text-secondary">“{{ $story['quotes'][1] }}”</blockquote>
            </figure>
            <figure>
                <p class="label-sm text-stone">To young professionals</p>
                <blockquote class="mt-4 text-xl font-light leading-snug text-secondary">“{{ $story['quotes'][2] }}”</blockquote>
            </figure>
            <figure>
                <p class="label-sm text-stone">The next decade</p>
                <p class="mt-4 leading-relaxed text-on-surface/80">{{ $story['vision'] }}</p>
            </figure>
        </div>
    </div>
</section>
