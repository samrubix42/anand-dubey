<div class="home-rs overflow-x-clip">
    @include('partials.site.header-home')

    <main>
        {{-- ───────────── Hero ───────────── --}}
        @include('partials.site.page-hero', [
            'image' => 'images/pages/contact-hero.webp',
            'imageWidth' => 1920,
            'imageHeight' => 1280,
            'imageAlt' => 'Anand Dubey in conversation on stage at the Ideas Matter Most talk show, IIM Sambalpur',
            'imagePosition' => 'object-[70%_center]',
            'breadcrumb' => 'Contact',
            'titleSmall' => 'great conversations',
            'titleLarge' => 'begin with a hello',
            'lead' => 'Have an interesting idea, an industry question, a speaking opportunity or a vision for transforming a traditional business? I would love to hear from you.',
            'eyebrow' => 'Anand Dubey',
        ])

        {{-- ───────────── Intro + form ───────────── --}}
        <section id="contact" class="bg-surface">
            <div class="mx-auto grid max-w-[1200px] gap-14 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-12 lg:gap-20">
                <div class="lg:col-span-5">
                    <h2 class="rs-title">Let’s Explore What Is Possible</h2>
                    <p class="rs-sub mt-4">Speaking · Media · Industry · Collaborations</p>

                    <div class="mt-8 space-y-5 text-lg leading-relaxed text-black">
                        <p>I welcome conversations with educational institutions, industry associations, entrepreneurs, media professionals and individuals who believe in the power of learning and meaningful collaboration.</p>
                        <p>For speaking invitations, please share your event, audience and preferred date.</p>
                    </div>

                    <ul class="mt-10 divide-y divide-[#e2e2e2] border-y border-[#e2e2e2]">
                        <li>
                            <a href="{{ \App\Support\Profile::LINKEDIN }}" target="_blank" rel="noopener noreferrer me" class="flex items-center justify-between py-4 text-[15px] uppercase text-black transition-colors hover:text-primary">
                                Connect on LinkedIn <span aria-hidden="true">↗</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('certificates') }}" class="flex items-center justify-between py-4 text-[15px] uppercase text-black transition-colors hover:text-primary">
                                Certificates &amp; awards <span aria-hidden="true">➜</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div id="contact-form" class="lg:col-span-7">
                    <div class="border border-[#e2e2e2]">
                        <div class="px-6 pt-8 md:px-10">
                            <h2 class="text-xl font-normal uppercase text-black">Send a message</h2>
                            <p class="mt-2 text-[#9c9c9c]">Anand’s team will get back to you.</p>
                        </div>
                        <livewire:contact-form />
                    </div>
                </div>
            </div>
        </section>

        {{-- ───────────── Signature keynotes ───────────── --}}
        <section id="speaking" aria-labelledby="topics-title" class="bg-sand">
            <div class="mx-auto max-w-[1200px] px-5 py-24 md:px-10 md:py-32">
                <div class="text-center">
                    <h2 id="topics-title" class="rs-title">Signature Keynotes</h2>
                    <p class="rs-sub mt-4">Choose a topic for your event</p>
                </div>

                <ol class="mx-auto mt-16 max-w-2xl divide-y divide-black/10">
                    @foreach ($topics as $topic)
                        <li wire:key="topic-{{ $loop->index }}" class="flex gap-6 py-8 first:pt-0 last:pb-0">
                            <span class="font-serif-press text-xl text-[#9c9c9c]">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <h3 class="text-lg font-normal uppercase text-black">{{ $topic['title'] }}</h3>
                                <p class="mt-2 text-lg leading-relaxed text-black/70">{{ $topic['summary'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>

                <div class="mt-16 text-center">
                    <a href="#contact-form" class="rs-btn">Invite me to speak <span aria-hidden="true">➜</span></a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site.footer-home')
</div>
