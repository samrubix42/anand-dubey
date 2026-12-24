<div class="home-rs overflow-x-clip">
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero ───────────── --}}
        @include('partials.site.page-hero', [
            'image' => 'images/home2-hero-banner.webp',
            'imageWidth' => 1344,
            'imageHeight' => 756,
            'imageAlt' => 'Studio portrait of Anand Dubey',
            'imagePosition' => 'object-[75%_center]',
            'breadcrumb' => 'Press',
            'titleSmall' => 'in the',
            'titleLarge' => 'press',
            'lead' => 'Magazine covers, interviews and profiles on Anand Dubey’s journey — from a farming village in Uttar Pradesh to building India’s organised laundry industry.',
            'eyebrow' => 'Press & media',
        ])

        {{-- ───────────── As featured on ───────────── --}}
        <section aria-label="As featured on" class="bg-[#efefef]">
            <div class="mx-auto max-w-[1200px] px-5 py-14 text-center md:px-10 md:py-16">
                <p class="text-sm font-normal uppercase tracking-[0.14em] text-[#666]">As featured on</p>
                <ul class="mt-8 flex flex-wrap items-center justify-center gap-x-10 gap-y-4">
                    @foreach ($outlets as $outlet)
                        <li wire:key="outlet-{{ $loop->index }}" class="font-serif-press text-xl text-[#8a8a8a] md:text-[22px]">{{ $outlet }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Lead cover story ───────────── --}}
        <section id="cover-story" class="bg-sand">
            <div class="mx-auto grid max-w-[1200px] items-center gap-14 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-2 lg:gap-20">
                <div>
                    <h2 class="rs-title">Cover Story</h2>
                    <p class="rs-sub mt-4">{{ $coverStory['outlet'] }} · {{ $coverStory['date'] }}</p>
                    <p class="mt-8 max-w-md text-lg leading-relaxed text-black">“{{ $coverStory['title'] }}” — the story of how Anand helped build India’s organised laundry industry, from roots in rural Uttar Pradesh to the future of commercial laundry.</p>
                    <a href="{{ $coverStory['url'] }}" target="_blank" rel="noopener noreferrer" class="rs-btn mt-10">Read the cover story <span aria-hidden="true">➜</span></a>
                </div>

                <a href="{{ $coverStory['url'] }}" target="_blank" rel="noopener noreferrer" class="group mx-auto block w-full max-w-[360px] lg:mr-0">
                    <img
                        src="{{ asset($coverStory['image']) }}"
                        alt="{{ $coverStory['imageAlt'] }}"
                        width="{{ $coverStory['imageWidth'] }}"
                        height="{{ $coverStory['imageHeight'] }}"
                        loading="lazy"
                        class="w-full rounded-lg transition-transform duration-500 group-hover:-translate-y-1"
                    >
                </a>
            </div>
        </section>

        {{-- ───────────── Magazine covers ───────────── --}}
        <section aria-labelledby="covers-title" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 id="covers-title" class="rs-title">Magazine Covers</h2>
                <p class="rs-sub mt-4">Featured on the cover</p>

                <ul class="mt-16 grid gap-6 text-left sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($covers as $item)
                        <li wire:key="cover-{{ $loop->index }}">
                            @include('partials.press-card', ['item' => $item, 'aspect' => 'aspect-[3/4]'])
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Interviews and profiles ───────────── --}}
        <section aria-labelledby="stories-title" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 id="stories-title" class="rs-title">Featured Stories</h2>
                <p class="rs-sub mt-4">Interviews and profiles</p>

                <ul class="mt-16 grid gap-6 text-left sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($stories as $item)
                        <li wire:key="story-{{ $loop->index }}">
                            @include('partials.press-card', ['item' => $item, 'aspect' => 'aspect-[4/3]'])
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ───────────── Media enquiries ───────────── --}}
        <section id="contact" class="bg-surface">
            <div class="mx-auto max-w-[1200px] px-5 py-24 text-center md:px-10 md:py-32">
                <h2 class="rs-title">Media Enquiries</h2>
                <p class="rs-sub mt-4">Interviews, features, podcasts and panel discussions</p>
                <div class="mt-10 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('contact') }}" class="rs-btn">Get in touch <span aria-hidden="true">➜</span></a>
                    <a href="{{ route('about') }}" class="rs-btn">Read his story</a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')
</div>
