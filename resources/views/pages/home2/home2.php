<?php

use App\Support\Profile;
use App\Support\Seo;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

new #[Layout('layouts::home2')] class extends Component
{
    /**
     * Alternate design of the home page: kept out of search results so it never competes with "/".
     */
    public function render(): View
    {
        return $this->view()->layoutData(['seo' => new Seo(
            title: 'Anand Dubey — Modernizing India’s Laundry Industry',
            description: Profile::SUMMARY,
            canonical: route('home2'),
            indexable: false,
        )]);
    }

    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'navigation' => [
                'About' => '#about',
                'Story' => '#story',
                'Career' => route('about'),
                'Impact' => '#impact',
                'JENSEN' => '#jensen',
                'Gallery' => '#gallery',
                'Media' => '#media',
            ],

            'footerLinks' => [
                'Home' => '#top',
                'About' => '#about',
                'Story' => '#story',
                'Career' => route('about'),
                'Impact' => '#impact',
                'JENSEN' => '#jensen',
                'Gallery' => '#gallery',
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
                'Hometown' => 'Purebadal, Bhadohi (Uttar Pradesh)',
            ],

            'expertise' => [
                ['title' => 'Business development', 'body' => 'Opening new markets and building lasting commercial partnerships.'],
                ['title' => 'Channel & dealer networks', 'body' => 'Scaling regional dealer ecosystems for machinery and local service.'],
                ['title' => 'Market expansion', 'body' => 'Growing organised retail laundry from pioneer stores to national scale.'],
                ['title' => 'Industrial laundry systems', 'body' => 'Delivering automated, water- and energy-efficient lines for institutions.'],
            ],

            'journey' => [
                ['when' => '1991', 'title' => 'Jawahar Navodaya Vidyalaya', 'body' => 'The first student from his region to qualify for JNV.'],
                ['when' => 'Early career', 'title' => 'MBA, then multinationals', 'body' => 'The first MBA in his community, then built commercial foundations at Godrej & Boyce and KOHLER in channel and market expansion.'],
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

            'story' => Profile::story(),
            'gallery' => Profile::gallery(),
            'albums' => Profile::galleryAlbums(),
            'awards' => Profile::awards(),
            'media' => Profile::media(),
        ];
    }
};
