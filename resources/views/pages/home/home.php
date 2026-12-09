<?php

use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Anand Dubey — Modernizing India’s Laundry Industry')] class extends Component
{
    /**
     * @return array<string, mixed>
     */
    public function with(): array
    {
        return [
            'navigation' => ['About' => '#about', 'Career' => '#career', 'Impact' => '#impact', 'JENSEN' => '#jensen', 'Media' => '#media'],

            'footerLinks' => ['Home' => '#top', 'About' => '#about', 'Career' => '#career', 'Journey' => '#journey', 'Impact' => '#impact', 'JENSEN' => '#jensen', 'Awards' => '#awards', 'Media' => '#media'],

            /*
             * Only verified recognition belongs here. Add formal awards as
             * ['year' => '', 'title' => '', 'by' => '', 'body' => '', 'url' => null].
             */
            'awards' => [
                ['year' => '2026', 'title' => 'Global Icon of the Indian Laundry', 'by' => 'Press profile · Karostartup & The Eastern Herald', 'body' => 'Profiled for shaping India’s commercial and retail laundry ecosystem — from early self-service laundromats and franchise expansion to industrial automation at JENSEN.', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry'],
            ],

            'media' => [
                ['type' => 'Interview', 'outlet' => 'Clean India Journal', 'date' => 'Nov 2025', 'title' => 'JENSEN: Taking charge of the sustainable commercial laundry growth in India', 'url' => 'https://cleanindiajournal.com/jensen-taking-charge-of-the-sustainable-commercial-laundry-gr0wth-in-india/'],
                ['type' => 'Profile', 'outlet' => 'The Eastern Herald', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://easternherald.com/2026/07/23/anand-dubey-global-icon-of-the-indian-laundry/'],
                ['type' => 'Profile', 'outlet' => 'Karostartup', 'date' => '2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.karostartup.com/article/anand-dubey-global-icon-of-the-indian-laundry'],
                ['type' => 'Profile', 'outlet' => 'Today News Standard', 'date' => 'Jul 2026', 'title' => 'Anand Dubey: Global icon of the Indian laundry', 'url' => 'https://www.todaynewsstandard.co.in/2026/07/anand-dubey-global-icon-of-indian_084139137.html'],
            ],

            'brands' => ['Godrej & Boyce', 'KOHLER', 'Alliance Laundry Systems', 'Speed Queen', 'UClean', 'JENSEN Group'],

            'stats' => [
                ['value' => 20, 'suffix' => '+', 'label' => 'Years in commercial & industrial laundry'],
                ['value' => 11, 'suffix' => '', 'label' => 'Years leading Alliance Laundry Systems India'],
                ['value' => 5000, 'suffix' => '+', 'label' => 'Speed Queen-equipped retail stores'],
                ['value' => 9, 'suffix' => '', 'label' => 'JENSEN tunnel washers running in India'],
            ],

            'facts' => [
                'Current role' => 'Country Head, India & South Asia',
                'Company' => 'JENSEN Group (since June 2025)',
                'Previously' => 'Country Manager, Alliance Laundry Systems (2014–2025)',
                'Experience' => '20+ years in commercial & industrial laundry',
                'Territory' => 'India · Nepal · Bhutan · South Asia',
                'Education' => 'MBA',
                'Core focus' => 'Industrial & large on-premise laundry (OPL)',
            ],

            'expertise' => [
                ['title' => 'Business development', 'body' => 'Opening new markets and turning early conversations into enduring commercial partnerships.'],
                ['title' => 'Channel & dealer networks', 'body' => 'Building regional dealer ecosystems that scale service and machinery distribution nationwide.'],
                ['title' => 'Market expansion', 'body' => 'Growing organised commercial laundry from pioneer outlets into a national retail category.'],
                ['title' => 'Industrial laundry systems', 'body' => 'Delivering automated, water- and energy-efficient lines for hotels, hospitals, and institutions.'],
            ],

            'journey' => [
                ['when' => 'Early career', 'title' => 'MBA, then multinationals', 'body' => 'Built commercial foundations at Godrej & Boyce and KOHLER across business development, channel strategy, and market expansion.'],
                ['when' => '2014', 'title' => 'First employee in India', 'body' => 'Joined Alliance Laundry Systems as its first India hire, later serving as Country Manager for India, Nepal, and Bhutan.'],
                ['when' => '2015', 'title' => 'Washeteria opens', 'body' => 'Partnered with ADD Laundry to launch Washeteria in Kharghar, Navi Mumbai — one of India’s earliest self-service laundromats.'],
                ['when' => '2016', 'title' => 'UClean and the franchise model', 'body' => 'Collaborated with Arunabh Sinha and Franchise India to supply commercial equipment and technical backing for UClean’s launch.'],
                ['when' => 'Pre-pandemic', 'title' => '~1,000 retail stores', 'body' => 'Organised retail laundry, powered by Speed Queen commercial washers, reached roughly a thousand outlets nationwide.'],
                ['when' => 'Post-pandemic', 'title' => '5,000+ retail stores', 'body' => 'Guided a five-fold expansion as organised retail laundry franchises scaled rapidly across metro and emerging cities.'],
                ['when' => 'June 2025', 'title' => 'Joins JENSEN Group', 'body' => 'Appointed Country Head for India and South Asia at JENSEN Group to lead heavy-duty, automated industrial laundry growth.'],
                ['when' => 'Today', 'title' => 'Industrial laundry at scale', 'body' => 'Nine JENSEN tunnel washers operate across India — including four continuous processing lines for Indian Railways.'],
            ],

            'milestones' => [
                ['year' => '2015', 'title' => 'Washeteria', 'place' => 'Kharghar, Navi Mumbai', 'body' => 'One of India’s earliest self-service laundromats, launched with ADD Laundry.'],
                ['year' => '2016', 'title' => 'UClean', 'place' => 'With Arunabh Sinha & Franchise India', 'body' => 'Commercial machinery and technical backing that helped establish organised retail laundry franchising.'],
                ['year' => '5×', 'title' => 'The scale-up', 'place' => 'Nationwide', 'body' => 'Speed Queen-equipped outlets grew from roughly 1,000 to more than 5,000 stores.'],
            ],

            'franchises' => ['UClean', 'TumbleDry', 'Fabrico', 'Waasle'],

            'priorities' => [
                ['title' => 'Automation at scale', 'body' => 'Tunnel washer lines that process linen continuously — including four lines running for Indian Railways.'],
                ['title' => 'Service beyond the metros', 'body' => 'As demand spreads past the big cities: trained engineers in Tier-2 and Tier-3 cities, remote monitoring and local spare parts.'],
                ['title' => 'Building skills', 'body' => 'Hands-on workshops today, and a JENSEN Academy model being explored with industry bodies to close the skills gap.'],
            ],

            'sectors' => [
                'hospitality' => ['label' => 'Hospitality', 'title' => 'Five-star finish, at volume', 'body' => 'Luxury hotels need linen that is consistently immaculate. Flatwork ironers and automated wash lines deliver that finish while cutting water and energy per kilo.', 'points' => ['Flatwork ironers for sheets and table linen', 'Centralised laundry hubs serving multiple properties', 'Lower water and energy use per kilo']],
                'healthcare' => ['label' => 'Healthcare', 'title' => 'Hygiene by design', 'body' => 'Hospital laundry must keep soiled and clean linen strictly apart. Barrier washers build that separation into the machine itself.', 'points' => ['Hospital barrier washers', 'Clear soiled / clean separation', 'Reliable, repeatable wash processes']],
                'institutional' => ['label' => 'Institutional', 'title' => 'Industrial scale, automated', 'body' => 'Large institutions and central processing plants run on throughput. Tunnel washers process linen continuously with minimal manual handling.', 'points' => ['Industrial tunnel washers', 'Automated, continuous processing', 'Water- and energy-efficient operation']],
            ],
        ];
    }
};
