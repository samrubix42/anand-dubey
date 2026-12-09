<div class="space-y-4">
    <div class="grid gap-3 md:grid-cols-3" role="tablist" aria-label="Career chapters">
        @foreach ($this->chapters as $key => $chapter)
            @php($isSelected = $selected === $key)
            <button
                wire:key="chapter-{{ $key }}"
                type="button"
                role="tab"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                wire:click="select('{{ $key }}')"
                @class([
                    'group flex flex-col justify-between rounded-xl border p-5 text-left transition-colors duration-200 md:p-6',
                    'border-secondary bg-secondary text-tertiary' => $isSelected,
                    'border-border bg-surface text-secondary hover:border-secondary/35' => ! $isSelected,
                ])
            >
                <div class="flex items-center justify-between gap-3">
                    <span @class([
                        'label-sm',
                        'text-primary' => $isSelected,
                        'text-stone' => ! $isSelected,
                    ])>
                        {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }} · {{ $chapter['period'] }}
                    </span>

                    <span @class([
                        'size-2 rounded-full transition-colors',
                        'bg-primary' => $isSelected,
                        'bg-border group-hover:bg-secondary/30' => ! $isSelected,
                    ]) aria-hidden="true"></span>
                </div>

                <span class="mt-4 block font-display text-2xl uppercase leading-none tracking-tight md:text-[30px]">
                    {{ $chapter['company'] }}
                </span>

                <span @class([
                    'mt-2 block text-xs',
                    'text-tertiary/65' => $isSelected,
                    'text-secondary/55' => ! $isSelected,
                ])>
                    {{ $chapter['location'] }}
                </span>
            </button>
        @endforeach
    </div>

    @php($active = $this->chapters[$selected])

    <article
        wire:key="detail-{{ $selected }}"
        x-data="{ shown: false }"
        x-init="requestAnimationFrame(() => shown = true)"
        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-2'"
        class="relative overflow-hidden rounded-xl border border-border bg-surface p-6 transition duration-300 ease-out md:p-10"
        role="tabpanel"
    >
        <div class="grid gap-8 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-7">
                <p class="label-sm text-primary">{{ $active['period'] }} · {{ $active['location'] }}</p>
                <h3 class="mt-3 font-serif text-2xl leading-tight text-secondary md:text-headline-md">{{ $active['role'] }}</h3>
                <p class="mt-1.5 text-sm font-medium text-stone">{{ $active['company'] }}</p>
                <p class="mt-5 text-body-lg text-secondary/70">{{ $active['summary'] }}</p>
            </div>

            <div class="lg:col-span-5 lg:border-l lg:border-border lg:pl-10">
                <p class="label-sm text-stone">Key highlights</p>
                <ul class="mt-3 divide-y divide-border border-t border-border">
                    @foreach ($active['highlights'] as $index => $highlight)
                        <li
                            wire:key="highlight-{{ $selected }}-{{ $index }}"
                            class="flex items-baseline gap-4 py-3.5 text-[15px] leading-relaxed text-secondary/85 transition duration-300 ease-out"
                            :class="shown ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-2'"
                            style="transition-delay: {{ 90 + $index * 70 }}ms"
                        >
                            <span class="font-mono text-xs font-medium text-primary">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $highlight }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div wire:loading.flex class="absolute inset-0 items-center justify-center bg-surface/75 backdrop-blur-[1px]">
            <span class="label-sm text-stone">Loading…</span>
        </div>
    </article>
</div>