<?php

use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public string $selected = 'jensen';

    /**
     * @return array<string, array{period: string, company: string, role: string, location: string, summary: string, highlights: list<string>}>
     */
    #[Computed]
    public function chapters(): array
    {
        return [
            'early' => [
                'period' => 'Post-MBA',
                'company' => 'Godrej & Boyce · KOHLER',
                'role' => 'Business Development & Channel Management',
                'location' => 'India',
                'summary' => 'After completing an MBA, Anand built his foundation with multinational corporations, learning how products reach markets at scale.',
                'highlights' => [
                    'Business development across new territories',
                    'Channel and dealer management',
                    'Market expansion strategy',
                ],
            ],
            'als' => [
                'period' => 'From 2014 · 10+ years',
                'company' => 'Alliance Laundry Systems',
                'role' => 'Country Manager — India, Nepal & Bhutan',
                'location' => 'India · Nepal · Bhutan',
                'summary' => 'Joined as the company’s first employee in India and spent over a decade building commercial laundry ecosystems and dealer networks across the region.',
                'highlights' => [
                    'First Alliance Laundry Systems hire in India',
                    'Built dealer networks across three countries',
                    'Scaled Speed Queen-equipped stores from ~1,000 to 5,000+',
                ],
            ],
            'jensen' => [
                'period' => 'Present',
                'company' => 'JENSEN Group',
                'role' => 'Country Head — India & South Asia',
                'location' => 'India & South Asia',
                'summary' => 'Leads large-scale, sustainable and automated industrial laundry operations for hospitality, healthcare and institutional sectors.',
                'highlights' => [
                    'Industrial tunnel washers & hospital barrier washers',
                    'Flatwork ironers for five-star hotels',
                    'Water- and energy-efficient centralized laundry hubs',
                ],
            ],
        ];
    }

    public function select(string $chapter): void
    {
        if (array_key_exists($chapter, $this->chapters)) {
            $this->selected = $chapter;
        }
    }
};
?>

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
