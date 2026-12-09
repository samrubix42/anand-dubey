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
                'period' => '2014 — 2025 · 11 years',
                'company' => 'Alliance Laundry Systems',
                'role' => 'Country Manager — India, Nepal & Bhutan',
                'location' => 'India · Nepal · Bhutan',
                'summary' => 'Joined as the company’s first employee in India and spent eleven years building commercial laundry ecosystems, dealer networks and the retail franchise model across the region.',
                'highlights' => [
                    'First Alliance Laundry Systems hire in India',
                    'Backed early laundromats and the UClean franchise launch',
                    'Speed Queen-equipped stores grew from ~1,000 to 5,000+',
                ],
            ],
            'jensen' => [
                'period' => 'Since June 2025',
                'company' => 'JENSEN Group',
                'role' => 'Country Head — India & South Asia',
                'location' => 'India & South Asia',
                'summary' => 'Leads JENSEN’s growth across India and South Asia, with a focus on industrial and large on-premise laundry for healthcare, hospitality and industrial customers.',
                'highlights' => [
                    'Tunnel washer lines, including four for Indian Railways',
                    'Service engineers and spare parts reaching Tier-2 and Tier-3 cities',
                    'Automation, energy efficiency and water conservation',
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
