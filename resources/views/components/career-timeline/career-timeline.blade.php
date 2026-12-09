<div class="grid gap-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-12">
    <ol class="flex flex-col border-l-2 border-muted" role="tablist" aria-label="Career chapters">
        @foreach ($this->chapters as $key => $chapter)
            <li wire:key="chapter-{{ $key }}">
                <button
                    type="button"
                    role="tab"
                    aria-selected="{{ $selected === $key ? 'true' : 'false' }}"
                    wire:click="select('{{ $key }}')"
                    @class([
                        '-ml-0.5 w-full border-l-2 py-5 pl-6 pr-4 text-left transition-colors duration-200',
                        'border-primary bg-neutral' => $selected === $key,
                        'border-transparent hover:border-secondary hover:bg-neutral/60' => $selected !== $key,
                    ])
                >
                    <span @class(['label-sm block', 'text-primary' => $selected === $key, 'text-on-surface/60' => $selected !== $key])>{{ $chapter['period'] }}</span>
                    <span class="mt-2 block font-display text-3xl uppercase leading-none md:text-4xl">{{ $chapter['company'] }}</span>
                </button>
            </li>
        @endforeach
    </ol>

    @php($active = $this->chapters[$selected])

    <article
        wire:key="detail-{{ $selected }}"
        x-data="{ shown: false }"
        x-init="requestAnimationFrame(() => shown = true)"
        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
        class="card relative overflow-hidden p-6 transition duration-500 ease-out md:p-10"
        role="tabpanel"
    >
        <div class="flex flex-wrap items-center gap-2">
            <span class="chip bg-primary text-tertiary">{{ $active['period'] }}</span>
            <span class="chip">{{ $active['location'] }}</span>
        </div>

        <h3 class="mt-6 font-serif text-3xl leading-tight md:text-headline-md">{{ $active['role'] }}</h3>
        <p class="label-sm mt-2 text-on-surface/60">{{ $active['company'] }}</p>

        <p class="mt-6 text-body-lg text-on-surface/80">{{ $active['summary'] }}</p>

        <ul class="mt-8 divide-y divide-border border-y border-border">
            @foreach ($active['highlights'] as $index => $highlight)
                <li
                    wire:key="highlight-{{ $selected }}-{{ $index }}"
                    class="flex items-baseline gap-4 py-4 transition duration-500 ease-out"
                    :class="shown ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-3'"
                    style="transition-delay: {{ 150 + $index * 100 }}ms"
                >
                    <span class="font-mono text-sm text-primary">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $highlight }}</span>
                </li>
            @endforeach
        </ul>

        <div wire:loading.flex class="absolute inset-0 items-center justify-center bg-surface/70">
            <span class="label-sm">Loading…</span>
        </div>
    </article>
</div>