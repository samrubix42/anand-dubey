{{-- Expects: $facts, $brands, $label --}}
<section id="about" class="mx-auto max-w-[1200px] scroll-mt-20 px-5 py-20 md:px-8 md:py-28">
    <header class="max-w-3xl">
        <p class="label-sm text-primary">{{ $label }}</p>
        <h2 class="font-serif mt-4 text-[30px] leading-[1.2] md:text-[40px]">A business leader who helped turn laundry into an organised industry in India.</h2>
    </header>

    <div class="mt-12 grid gap-12 lg:grid-cols-2 lg:gap-20">
        <div class="space-y-5 text-lg leading-relaxed text-secondary/70">
            <p>Anand Dubey is widely recognised for modernizing India’s commercial and retail laundry sector.</p>
            <p>After an MBA and roles at Godrej &amp; Boyce and KOHLER, he became Alliance Laundry Systems’ first employee in India in 2014 and spent eleven years building its dealer networks and the retail franchise model.</p>
            <p>Since June 2025 he has led JENSEN Group in India and South Asia, focused on industrial and large on-premise laundry for healthcare, hospitality and industrial customers.</p>
        </div>

        <div>
            <h3 class="label-sm pb-4 text-stone">At a glance</h3>
            <dl class="grid gap-x-10 sm:grid-cols-2">
                @foreach ($facts as $label => $value)
                    <div
                        wire:key="fact-{{ $loop->index }}"
                        @class(['border-t border-border py-4', 'sm:col-span-2' => $loop->last && count($facts) % 2 === 1])
                    >
                        <dt class="text-sm text-stone">{{ $label }}</dt>
                        <dd class="mt-1 font-medium">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>

    <div class="mt-16 flex flex-col gap-4 border-t border-border pt-8 md:flex-row md:items-center md:gap-10">
        <span class="label-sm shrink-0 text-stone">Worked with</span>
        <ul class="flex flex-wrap gap-x-8 gap-y-2">
            @foreach ($brands as $brand)
                <li wire:key="brand-{{ $loop->index }}" class="text-[15px] font-medium text-secondary/45">{{ $brand }}</li>
            @endforeach
        </ul>
    </div>
</section>
