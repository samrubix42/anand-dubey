<div class="home-rs overflow-x-clip">
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero ───────────── --}}
        @include('partials.site.page-hero', [
            'image' => 'images/pages/about-hero.webp',
            'imageWidth' => 1920,
            'imageHeight' => 1080,
            'imageAlt' => 'Anand Dubey standing beside industrial washer-extractors in a commercial laundry',
            'imagePosition' => 'object-[70%_top]',
            'breadcrumb' => 'About',
            'titleSmall' => 'about',
            'titleLarge' => 'anand dubey',
            'lead' => 'From Navodaya to the world.',
            'eyebrow' => 'Industry Leader · Speaker · Mentor',
        ])

        {{-- ───────────── Introduction: photo left, text right ───────────── --}}
        <section id="about" class="grid bg-surface lg:grid-cols-2">
            <div class="relative min-h-[420px] bg-black lg:min-h-[640px]">
                <img
                    src="{{ asset('images/pages/about-portrait.webp') }}"
                    alt="Anand Dubey in a traditional shawl, thoughtful portrait"
                    width="1065"
                    height="1600"
                    loading="lazy"
                    class="absolute inset-0 size-full object-cover object-top grayscale"
                >
            </div>

            <div class="flex items-center px-5 py-20 md:px-16 lg:py-24">
                <div class="max-w-lg">
                    <h2 class="rs-title">Anand Dubey</h2>
                    <p class="rs-sub mt-4">Industry Leader · Laundry Expert · Speaker · Mentor</p>

                    {{-- Self-contained answer paragraph: what search engines and AI assistants quote for "Who is Anand Dubey?" --}}
                    <p class="mt-8 text-lg leading-relaxed text-black">{{ \App\Support\Profile::summary() }}</p>

                    <a href="{{ route('contact') }}" class="rs-btn mt-10">Invite me to speak <span aria-hidden="true">➜</span></a>
                </div>
            </div>
        </section>

        {{-- ───────────── Worked with (styled like "As featured on") ───────────── --}}
        <section aria-label="Worked with" class="bg-[#efefef]">
            <div class="mx-auto max-w-[1200px] px-5 py-14 text-center md:px-10 md:py-16">
                <p class="text-sm font-normal uppercase tracking-[0.14em] text-[#666]">Worked with</p>
                <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                    @foreach ($brands as $brand)
                        <li wire:key="brand-{{ $loop->index }}" class="font-serif-press text-xl text-[#8a8a8a] md:text-[22px]">{{ $brand }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── At a glance ───────────── --}}
        <section aria-labelledby="glance-title" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 id="glance-title" class="rs-title">At a glance</h2>

                <dl class="mt-16 grid gap-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facts as $label => $value)
                        <div wire:key="fact-{{ $loop->index }}">
                            <dt class="text-sm uppercase tracking-[0.14em] text-[#9c9c9c]">{{ $label }}</dt>
                            <dd class="mx-auto mt-3 max-w-[15rem] text-lg leading-snug text-black">{{ $value }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- ───────────── My story ───────────── --}}
        <section id="story" aria-labelledby="story-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 md:px-10 md:py-32">
                <div class="text-center">
                    <h2 id="story-title" class="rs-title">My Story</h2>
                    <p class="rs-sub mt-4">From Navodaya to the world</p>
                </div>

                <div class="mx-auto mt-16 max-w-2xl divide-y divide-[#e2e2e2]">
                    @foreach ($chapters as $chapter)
                        <article wire:key="chapter-{{ $chapter['id'] }}" id="{{ $chapter['id'] }}" class="py-10 first:pt-0 last:pb-0">
                            <h3 class="text-xl font-normal uppercase text-black">{{ $chapter['title'] }}</h3>
                            <p class="mt-4 text-lg leading-relaxed text-black/75">{{ $chapter['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Quote ───────────── --}}
        <section class="relative isolate overflow-hidden bg-secondary text-tertiary">
            <img
                src="{{ asset('images/pages/about-travel.webp') }}"
                alt=""
                width="1920"
                height="1080"
                loading="lazy"
                class="absolute inset-0 -z-10 size-full object-cover opacity-30"
            >
            <figure class="mx-auto max-w-[1000px] px-5 py-28 text-center md:px-10 md:py-40">
                <blockquote>
                    <p lang="hi" class="text-[32px] font-light leading-[1.3] md:text-[48px]">“{{ $quote['text'] }}”</p>
                    <p class="mt-4 text-xl font-light text-tertiary/80 md:text-2xl">{{ $quote['translation'] }}</p>
                </blockquote>
                <figcaption class="mt-8 text-sm uppercase tracking-[5px] text-tertiary/60">Anand Dubey</figcaption>
            </figure>
        </section>

        {{-- ───────────── Expertise ───────────── --}}
        <section id="expertise" aria-labelledby="expertise-title" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 id="expertise-title" class="rs-title">What I Do</h2>
                <p class="rs-sub mt-4">Traditional does not mean outdated</p>

                <div class="mt-16 grid gap-12 md:mt-20 md:grid-cols-3 md:gap-10">
                    @foreach ($expertise as $item)
                        <article wire:key="expertise-{{ $loop->index }}">
                            <h3 class="text-xl font-normal uppercase text-black">{{ $item['title'] }}</h3>
                            <p class="mx-auto mt-4 max-w-xs leading-relaxed text-black/70">{{ $item['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Quick answers (answer-engine friendly Q&A) ───────────── --}}
        <section id="faq" aria-labelledby="faq-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 md:px-10 md:py-32">
                <h2 id="faq-title" class="rs-title text-center">Quick Answers</h2>

                <div class="mx-auto mt-16 max-w-2xl divide-y divide-[#e2e2e2]">
                    @foreach ($questions as $item)
                        <div wire:key="faq-{{ $loop->index }}" class="py-8 first:pt-0 last:pb-0">
                            <h3 class="text-lg font-normal uppercase text-black">{{ $item['question'] }}</h3>
                            <p class="mt-3 text-lg leading-relaxed text-black/75">{{ $item['answer'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ───────────── Contact ───────────── --}}
        <section id="contact" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">Let’s Start a Conversation</h2>
                <p class="rs-sub mt-4">The best chapters are still being written</p>
                <a href="{{ route('contact') }}" class="rs-btn mt-10">Get in touch <span aria-hidden="true">➜</span></a>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')
</div>
