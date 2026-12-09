<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts::home2')] #[Title('Anand Dubey — Modernizing India’s Laundry Industry')] class extends Component
{
    public string $selectedChapter = 'jensen';

    public function selectChapter(string $chapter): void
    {
        if (array_key_exists($chapter, $this->chapters())) {
            $this->selectedChapter = $chapter;
        }
    }

    /**
     * @return array<string, array{period: string, company: string, role: string, location: string, summary: string, highlights: list<string>}>
     */
    private function chapters(): array
    {
        return [
            'early' => [
                'period' => 'Post-MBA',
                'company' => 'Godrej & Boyce · KOHLER',
                'role' => 'Business Development & Channel Management',
                'location' => 'India',
                'summary' => 'After completing an MBA, Anand built his commercial foundation with multinational brands, mastering distribution networks and market entry at scale.',
                'highlights' => [
                    'Business development across emerging regional territories',
                    'Channel and dealer network management',
                    'Go-to-market execution for institutional categories',
                ],
            ],
            'als' => [
                'period' => '2014 — 2025 · 11 years',
                'company' => 'Alliance Laundry Systems',
                'role' => 'Country Manager — India, Nepal & Bhutan',
                'location' => 'India · Nepal · Bhutan',
                'summary' => 'Joined as the company’s first employee in India and spent eleven years building commercial laundry ecosystems, dealer networks, and the organised retail franchise model.',
                'highlights' => [
                    'First Alliance Laundry Systems employee in India',
                    'Backed early self-service laundromats and the UClean franchise launch',
                    'Speed Queen-equipped retail stores scaled from ~1,000 to 5,000+',
                ],
            ],
            'jensen' => [
                'period' => 'Since June 2025',
                'company' => 'JENSEN Group',
                'role' => 'Country Head — India & South Asia',
                'location' => 'India & South Asia',
                'summary' => 'Leads JENSEN Group’s expansion across India and South Asia, focused on automated industrial laundry and large on-premise installations for healthcare, hospitality, and institutions.',
                'highlights' => [
                    'Nine JENSEN tunnel washers running in India, including four for Indian Railways',
                    'Service engineers and local spare parts reaching Tier-2 and Tier-3 cities',
                    'High-throughput automation with measurable water and energy savings',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'navigation' => [
                'About' => '#about',
                'Career' => '#career',
                'Impact' => '#impact',
                'JENSEN' => '#jensen',
                'Media' => '#media',
            ],

            'footerLinks' => [
                'Home' => '#top',
                'About' => '#about',
                'Career' => '#career',
                'Impact' => '#impact',
                'JENSEN' => '#jensen',
                'Awards' => '#awards',
                'Media' => '#media',
            ],

            'brands' => ['Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'Speed Queen', 'UClean', 'JENSEN Group'],

            'stats' => [
                ['value' => 20, 'suffix' => '+', 'label' => 'Years in commercial & industrial laundry'],
                ['value' => 11, 'suffix' => '', 'label' => 'Years leading Alliance Laundry Systems India'],
                ['value' => 5000, 'suffix' => '+', 'label' => 'Speed Queen-equipped retail stores'],
                ['value' => 9, 'suffix' => '', 'label' => 'JENSEN tunnel washers running in India'],
            ],

            'facts' => [
                'Current role' => 'Country Head · JENSEN Group',
                'Previously' => 'Country Manager · Alliance Laundry',
                'Territory' => 'India · Nepal · Bhutan · South Asia',
            ],

            'expertise' => [
                ['title' => 'Business development', 'body' => 'Opening new markets and building lasting commercial partnerships.'],
                ['title' => 'Channel & dealer networks', 'body' => 'Scaling regional dealer ecosystems for machinery and local service.'],
                ['title' => 'Market expansion', 'body' => 'Growing organised retail laundry from pioneer stores to national scale.'],
                ['title' => 'Industrial laundry systems', 'body' => 'Delivering automated, water- and energy-efficient lines for institutions.'],
            ],

            'chapters' => $this->chapters(),

            'journey' => [
                ['when' => 'Early career', 'title' => 'MBA, then multinationals', 'body' => 'Built commercial foundations at Godrej & Boyce and KOHLER in channel and market expansion.'],
                ['when' => '2014', 'title' => 'First employee in India', 'body' => 'Joined Alliance Laundry Systems as its first India hire, later leading India, Nepal, and Bhutan.'],
                ['when' => '2015', 'title' => 'Washeteria opens', 'body' => 'Partnered with ADD Laundry to launch one of India’s earliest self-service laundromats in Navi Mumbai.'],
                ['when' => '2016', 'title' => 'UClean and franchising', 'body' => 'Supplied machinery and technical backing with Arunabh Sinha and Franchise India for UClean’s launch.'],
                ['when' => 'Pre-pandemic', 'title' => '~1,000 retail stores', 'body' => 'Organised retail laundry powered by Speed Queen reached roughly a thousand outlets nationwide.'],
                ['when' => 'Post-pandemic', 'title' => '5,000+ retail stores', 'body' => 'Guided a five-fold expansion as retail laundry franchises scaled across metro and Tier-2/3 cities.'],
                ['when' => 'June 2025', 'title' => 'Joins JENSEN Group', 'body' => 'Appointed Country Head for India and South Asia to lead automated industrial laundry growth.'],
                ['when' => 'Today', 'title' => 'Industrial laundry at scale', 'body' => 'Nine JENSEN tunnel washers run across India — including four continuous lines for Indian Railways.'],
            ],

            'milestones' => [
                ['year' => '2015', 'title' => 'Washeteria', 'place' => 'Kharghar, Navi Mumbai', 'body' => 'One of India’s earliest self-service laundromats, launched with ADD Laundry.'],
                ['year' => '2016', 'title' => 'UClean', 'place' => 'With Arunabh Sinha & Franchise India', 'body' => 'Commercial machinery and technical backing that helped establish organised retail laundry franchising.'],
                ['year' => '5×', 'title' => 'The scale-up', 'place' => 'Nationwide', 'body' => 'Speed Queen-equipped outlets grew from roughly 1,000 to more than 5,000 stores.'],
            ],

            'franchises' => ['UClean', 'TumbleDry', 'Fabrico', 'Waasle'],

            'priorities' => [
                ['title' => 'Automation at scale', 'body' => 'Tunnel washer lines that process linen continuously — including four lines running for Indian Railways.'],
                ['title' => 'Service beyond the metros', 'body' => 'Trained service engineers in Tier-2 and Tier-3 cities, remote diagnostics, and local spare parts availability.'],
                ['title' => 'Building industry skills', 'body' => 'Hands-on operator workshops today, alongside a JENSEN Academy model explored with industry bodies.'],
            ],

            'sectors' => [
                'hospitality' => [
                    'label' => 'Hospitality',
                    'title' => 'Five-star finish, at volume',
                    'body' => 'Luxury hotels require consistently immaculate linen. Flatwork ironers and automated wash lines deliver that finish while cutting water and energy per kilo.',
                    'points' => [
                        'Flatwork ironers for sheets and table linen',
                        'Centralised laundry hubs serving multiple properties',
                        'Lower water and energy consumption per kilogram',
                    ],
                ],
                'healthcare' => [
                    'label' => 'Healthcare',
                    'title' => 'Hygiene by design',
                    'body' => 'Hospital laundry must keep soiled and clean linen strictly separated. Barrier washers build physical infection control directly into the workflow.',
                    'points' => [
                        'Hospital barrier washers',
                        'Strict soiled-to-clean zone separation',
                        'Repeatable, validated thermal and chemical disinfection',
                    ],
                ],
                'institutional' => [
                    'label' => 'Institutional',
                    'title' => 'Industrial scale, automated',
                    'body' => 'Large institutions and central processing plants depend on continuous throughput with minimal manual handling.',
                    'points' => [
                        'Heavy-duty industrial tunnel washers',
                        'Automated, continuous batch processing',
                        'Water- and energy-efficient plant engineering',
                    ],
                ],
            ],

            'awards' => [
                ['year' => '2026', 'title' => 'Global Icon of the Indian Laundry', 'by' => 'Press profile · Karostartup & The Eastern Herald', 'body' => 'Profiled for shaping India’s commercial and retail laundry ecosystem — from early self-service laundromats and franchise expansion to industrial automation at JENSEN.', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry'],
            ],

            'media' => [
                ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date' => 'Nov 2025', 'title' => 'JENSEN: Taking charge of the sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/'],
                ['type' => 'Profile', 'outlet' => 'The Eastern Herald', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://easternherald.com/2026/07/23/anand-dubey-global-icon-of-the-indian-laundry/'],
                ['type' => 'Profile', 'outlet' => 'Karostartup', 'date' => '2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry'],
                ['type' => 'Profile', 'outlet' => 'Today News Standard', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.todaynewsstandard.co.in/2026/07/anand-dubey-global-icon-of-indian_084139137.html'],
            ],
        ];
    }
};
